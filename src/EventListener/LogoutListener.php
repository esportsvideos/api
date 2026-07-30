<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Enum\ErrorCode;
use App\Security\TokenConfig;
use App\Security\TokenManager;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LogoutEvent;

/**
 * Revokes the access and refresh tokens stored in Redis when the user hits
 * /token/logout, and returns a response that expires both token cookies.
 */
#[AsEventListener(event: LogoutEvent::class)]
final readonly class LogoutListener
{
    public function __construct(private TokenManager $tokenManager)
    {
    }

    public function __invoke(LogoutEvent $event): void
    {
        $request = $event->getRequest();
        $accessToken = $request->cookies->get(TokenConfig::ACCESS_COOKIE_NAME);
        $refreshToken = $request->cookies->get(TokenConfig::REFRESH_COOKIE_NAME);

        if (null === $accessToken && null === $refreshToken) {
            $event->setResponse(new JsonResponse(
                ['code' => ErrorCode::NO_ACTIVE_SESSION->value, 'message' => 'No active session.'],
                Response::HTTP_UNAUTHORIZED,
            ));

            return;
        }

        if (null !== $accessToken) {
            $this->tokenManager->revokeAccessToken($accessToken);
        }

        if (null !== $refreshToken) {
            $this->tokenManager->revokeRefreshToken($refreshToken);
        }

        $event->setResponse($this->tokenManager->createClearCookieResponse());
    }
}
