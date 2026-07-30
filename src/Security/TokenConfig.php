<?php

declare(strict_types=1);

namespace App\Security;

final class TokenConfig
{
    // Public mount point of the API behind the reverse proxy (Traefik strips it
    // before requests reach the app). Cookie paths must use client-visible paths,
    // so they are prefixed with it. API lives under /api, the site under / on
    // every environment.
    public const string PUBLIC_PATH_PREFIX = '/api';

    public const string ACCESS_COOKIE_NAME = 'token';
    public const string ACCESS_REDIS_PREFIX = 'auth:access:';
    public const int ACCESS_DURATION = 3600;
    public const int ACCESS_SIZE = 32;
    // Sent on every API request (all under /api), never to the site at /.
    public const string ACCESS_COOKIE_PATH = self::PUBLIC_PATH_PREFIX;

    public const string REFRESH_COOKIE_NAME = 'refresh_token';
    public const string REFRESH_REDIS_PREFIX = 'auth:refresh:';
    public const int REFRESH_DURATION = 604800; // 7 days
    public const int REFRESH_SIZE = 32;
    // Scoped to the token endpoints only (/api/token/refresh, /api/token/logout)
    // to keep the long-lived refresh token off every other request.
    public const string REFRESH_COOKIE_PATH = self::PUBLIC_PATH_PREFIX.'/token';

    // Absolute cap on a session's lifetime, counted from the initial login.
    // Refresh rotation renews tokens but never extends a session past this,
    // so a stolen refresh token cannot keep a session alive forever.
    public const int SESSION_MAX_DURATION = 2592000; // 30 days

    /**
     * Hashes a raw token for use as the Redis key so a Redis dump/leak never
     * exposes usable tokens (the raw token lives only in the client cookie).
     * SHA-256 needs no salt here: tokens are 256-bit random, not guessable.
     */
    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
