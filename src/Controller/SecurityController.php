<?php

declare(strict_types=1);

namespace App\Controller;

use App\Enum\ErrorCode;
use App\Repository\UserRepository;
use App\Security\TokenConfig;
use App\Security\TokenManager;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    public function __construct(
        private readonly TokenManager $tokenManager,
        private readonly UserRepository $userRepository,
        private readonly RateLimiterFactoryInterface $tokenRefreshLimiter,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
    ) {
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(): never
    {
        throw new \LogicException('This should never be reached — the authenticator handles /login.');
    }

    #[Route('/token/logout', name: 'logout', methods: ['POST'])]
    public function logout(): never
    {
        throw new \LogicException('This should never be reached — the logout firewall listener handles it.');
    }

    #[Route('/token/refresh', name: 'refresh_token', methods: ['POST'])]
    public function refresh(Request $request): JsonResponse
    {
        $limiter = $this->tokenRefreshLimiter->create($request->getClientIp());
        if (false === $limiter->consume()->isAccepted()) {
            return new JsonResponse(
                [
                    'code' => ErrorCode::TOO_MANY_REQUESTS->value,
                    'message' => 'Too many token refresh attempts. Try again later.',
                ],
                Response::HTTP_TOO_MANY_REQUESTS,
            );
        }

        $refreshToken = $request->cookies->get(TokenConfig::REFRESH_COOKIE_NAME);

        if (null === $refreshToken) {
            return new JsonResponse(
                [
                    'code' => ErrorCode::NO_REFRESH_TOKEN->value,
                    'message' => 'No refresh token provided.',
                ],
                Response::HTTP_UNAUTHORIZED,
            );
        }

        $data = $this->tokenManager->readRefreshToken($refreshToken);

        if (null === $data) {
            return $this->invalidRefreshToken();
        }

        $user = $this->userRepository->find($data->userId);

        // Same response as any invalid token so a deleted account is not
        // distinguishable from an expired token.
        if (null === $user) {
            return $this->invalidRefreshToken();
        }

        // Token minted before the user's sessions were revoked. Checked before
        // reuse detection: a token from an already-revoked generation grants
        // nothing, so replaying it must not trigger another revocation.
        if ($data->tokenVersion !== $user->getTokenVersion()) {
            return $this->invalidRefreshToken();
        }

        // Reuse of an already-consumed refresh token from the current generation
        // means it was likely stolen: revoke every session of the user, then
        // answer as for a plain invalid token so an attacker cannot tell reuse
        // detection apart from expiry.
        if ($data->used) {
            $user->incrementTokenVersion();
            $this->entityManager->flush();

            $this->logger->warning('Refresh token reuse detected, all sessions revoked.', [
                'userId' => $user->getId(),
                'tokenVersion' => $data->tokenVersion,
                'sessionStartedAt' => $data->sessionStartedAt,
                'ip' => $request->getClientIp(),
                'userAgent' => $request->headers->get('User-Agent'),
            ]);

            return $this->invalidRefreshToken();
        }

        // The session reached its absolute lifetime: rotation must not extend
        // it any further, the user has to log in again. Token TTLs are already
        // capped at session end; this guards against clock drift and legacy keys.
        if (time() >= $data->sessionStartedAt + TokenConfig::SESSION_MAX_DURATION) {
            return $this->invalidRefreshToken();
        }

        // The token expired between the read and the write: nothing was consumed,
        // so no new session may be minted.
        if (false === $this->tokenManager->markRefreshTokenUsed($refreshToken, $data)) {
            return $this->invalidRefreshToken();
        }

        $tokens = $this->tokenManager->createTokens($user, $data->sessionStartedAt);

        return $this->tokenManager->createTokenResponse($tokens);
    }

    private function invalidRefreshToken(): JsonResponse
    {
        return new JsonResponse(
            [
                'code' => ErrorCode::INVALID_REFRESH_TOKEN->value,
                'message' => 'Invalid or expired refresh token.',
            ],
            Response::HTTP_UNAUTHORIZED,
        );
    }
}
