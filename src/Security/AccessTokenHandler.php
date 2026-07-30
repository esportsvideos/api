<?php

declare(strict_types=1);

namespace App\Security;

use App\Repository\UserRepository;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

readonly class AccessTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private \Redis $userRedisClient,
        private UserRepository $userRepository,
    ) {
    }

    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        $value = $this->userRedisClient->get(TokenConfig::ACCESS_REDIS_PREFIX.TokenConfig::hash($accessToken));

        $data = TokenValue::decode($value);
        if (null === $data) {
            throw new BadCredentialsException('Invalid or expired token.');
        }

        return new UserBadge((string) $data->userId, function (string $id) use ($data) {
            $user = $this->userRepository->find($id);

            // Reject tokens minted before the user's sessions were revoked.
            if (null === $user || $data->tokenVersion !== $user->getTokenVersion()) {
                throw new BadCredentialsException('Invalid or expired token.');
            }

            return $user;
        });
    }
}
