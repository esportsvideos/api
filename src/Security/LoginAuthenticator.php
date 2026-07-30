<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\User;
use App\Enum\ErrorCode;
use App\Exception\InvalidEmailFormatException;
use App\Exception\InvalidJsonBodyException;
use App\Exception\MissingCredentialsException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\TooManyLoginAttemptsAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class LoginAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly TokenManager $tokenManager,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return 'login' === $request->attributes->get('_route') && $request->isMethod('POST');
    }

    public function authenticate(Request $request): Passport
    {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new InvalidJsonBodyException();
        }

        $content = $request->getContent();

        try {
            $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new InvalidJsonBodyException();
        }
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        if (!\is_string($email) || !\is_string($password) || '' === $email || '' === $password) {
            throw new MissingCredentialsException();
        }

        $violations = $this->validator->validate($email, [new Email(mode: 'strict')]);
        if (0 !== \count($violations)) {
            throw new InvalidEmailFormatException();
        }

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($password)
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        /** @var User $user */
        $user = $token->getUser();
        $tokens = $this->tokenManager->createTokens($user);

        return $this->tokenManager->createTokenResponse($tokens);
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        if ($exception instanceof TooManyLoginAttemptsAuthenticationException) {
            return new JsonResponse(
                [
                    'code' => ErrorCode::TOO_MANY_LOGIN_ATTEMPTS->value,
                    'message' => strtr($exception->getMessageKey(), $exception->getMessageData()),
                ],
                Response::HTTP_TOO_MANY_REQUESTS,
            );
        }

        return new JsonResponse(
            [
                'code' => ErrorCode::AUTHENTICATION_FAILED->value,
                'message' => strtr($exception->getMessageKey(), $exception->getMessageData()),
            ],
            Response::HTTP_UNAUTHORIZED,
        );
    }
}
