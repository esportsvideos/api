<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\User;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;

readonly class TokenManager
{
    public function __construct(private \Redis $userRedisClient)
    {
    }

    /**
     * Mints an access/refresh token pair. A login starts a new session; a
     * refresh passes the original session start so rotation never extends the
     * session past SESSION_MAX_DURATION — both TTLs are capped at session end.
     *
     * @return array{token: string, refresh_token: string, expires_at: int, refresh_expires_at: int}
     */
    public function createTokens(User $user, ?int $sessionStartedAt = null): array
    {
        $now = time();
        $sessionStartedAt ??= $now;
        $sessionEndsAt = $sessionStartedAt + TokenConfig::SESSION_MAX_DURATION;

        $value = new TokenValue((int) $user->getId(), $user->getTokenVersion(), $sessionStartedAt)->encode();

        $accessExpiresAt = min($now + TokenConfig::ACCESS_DURATION, $sessionEndsAt);
        $token = bin2hex(random_bytes(TokenConfig::ACCESS_SIZE));
        $this->userRedisClient->set(TokenConfig::ACCESS_REDIS_PREFIX.TokenConfig::hash($token), $value, $accessExpiresAt - $now);

        $refreshExpiresAt = min($now + TokenConfig::REFRESH_DURATION, $sessionEndsAt);
        $refreshToken = bin2hex(random_bytes(TokenConfig::REFRESH_SIZE));
        $this->userRedisClient->set(TokenConfig::REFRESH_REDIS_PREFIX.TokenConfig::hash($refreshToken), $value, $refreshExpiresAt - $now);

        return [
            'token' => $token,
            'refresh_token' => $refreshToken,
            'expires_at' => $accessExpiresAt,
            'refresh_expires_at' => $refreshExpiresAt,
        ];
    }

    public function revokeAccessToken(string $token): void
    {
        $this->userRedisClient->del(TokenConfig::ACCESS_REDIS_PREFIX.TokenConfig::hash($token));
    }

    public function revokeRefreshToken(string $refreshToken): void
    {
        $this->userRedisClient->del(TokenConfig::REFRESH_REDIS_PREFIX.TokenConfig::hash($refreshToken));
    }

    /**
     * Reads a refresh token's Redis value; null when unknown or expired.
     */
    public function readRefreshToken(string $refreshToken): ?TokenValue
    {
        $value = $this->userRedisClient->get(TokenConfig::REFRESH_REDIS_PREFIX.TokenConfig::hash($refreshToken));

        return TokenValue::decode($value);
    }

    /**
     * Marks a refresh token as consumed, keeping its TTL, so that a later replay
     * is detected as reuse instead of being silently treated as expired.
     *
     * XX guards against the key expiring between the read and this write: without
     * it, KEEPTTL on a missing key would recreate it with no TTL at all, leaving
     * an immortal "used" marker in Redis. Returns false when the key is gone,
     * meaning the token expired mid-request and must be rejected.
     */
    public function markRefreshTokenUsed(string $refreshToken, TokenValue $value): bool
    {
        $used = new TokenValue($value->userId, $value->tokenVersion, $value->sessionStartedAt, used: true)->encode();

        return true === $this->userRedisClient->set(TokenConfig::REFRESH_REDIS_PREFIX.TokenConfig::hash($refreshToken), $used, ['xx', 'keepttl']);
    }

    /**
     * @param array{token: string, refresh_token: string, expires_at: int, refresh_expires_at: int} $tokens
     */
    public function createTokenResponse(array $tokens): JsonResponse
    {
        // Tokens are delivered only via httpOnly cookies so an XSS cannot read them.
        // The body exposes expiry metadata only — never the token values.
        $response = new JsonResponse([
            'expires_at' => $tokens['expires_at'],
            'refresh_expires_at' => $tokens['refresh_expires_at'],
        ]);
        $response->headers->setCookie($this->createAccessCookie($tokens['token'], $tokens['expires_at']));
        $response->headers->setCookie($this->createRefreshCookie($tokens['refresh_token'], $tokens['refresh_expires_at']));

        return $response;
    }

    public function createClearCookieResponse(): JsonResponse
    {
        $response = new JsonResponse();
        // Path must match the original cookie for the browser to delete it.
        $response->headers->setCookie($this->createAccessCookie(null, 1));
        $response->headers->setCookie($this->createRefreshCookie(null, 1));

        return $response;
    }

    private function createAccessCookie(?string $value, int $expire): Cookie
    {
        return $this->createCookie(
            TokenConfig::ACCESS_COOKIE_NAME,
            $value,
            $expire,
            TokenConfig::ACCESS_COOKIE_PATH,
            Cookie::SAMESITE_LAX,
        );
    }

    private function createRefreshCookie(?string $value, int $expire): Cookie
    {
        // Strict: the refresh token is only ever sent by the front's own fetch
        // calls to /token/*, never through cross-site navigation.
        return $this->createCookie(
            TokenConfig::REFRESH_COOKIE_NAME,
            $value,
            $expire,
            TokenConfig::REFRESH_COOKIE_PATH,
            Cookie::SAMESITE_STRICT,
        );
    }

    /**
     * @param Cookie::SAMESITE_* $sameSite
     */
    private function createCookie(string $name, ?string $value, int $expire, string $path, string $sameSite): Cookie
    {
        return new Cookie(
            name: $name,
            value: $value,
            expire: $expire,
            path: $path,
            secure: true,
            httpOnly: true,
            sameSite: $sameSite,
        );
    }
}
