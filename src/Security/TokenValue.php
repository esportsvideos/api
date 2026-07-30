<?php

declare(strict_types=1);

namespace App\Security;

/**
 * A token's Redis value: the user it belongs to, the token version it was
 * minted with, when its session started (login time, carried over by refresh
 * rotation), and (for a refresh token) whether it has been consumed.
 * Serialized as self-documenting JSON,
 * e.g. {"userId":1,"tokenVersion":0,"sessionStartedAt":1753372800}.
 */
final readonly class TokenValue
{
    public function __construct(
        public int $userId,
        public int $tokenVersion,
        public int $sessionStartedAt,
        public bool $used = false,
    ) {
    }

    public function encode(): string
    {
        $data = [
            'userId' => $this->userId,
            'tokenVersion' => $this->tokenVersion,
            'sessionStartedAt' => $this->sessionStartedAt,
        ];
        if ($this->used) {
            $data['used'] = true;
        }

        return json_encode($data, JSON_THROW_ON_ERROR);
    }

    /**
     * Decodes a raw Redis value; null when it is missing or malformed.
     */
    public static function decode(mixed $value): ?self
    {
        if (!\is_string($value)) {
            return null;
        }

        try {
            $data = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        if (!\is_array($data)
            || !\is_int($data['userId'] ?? null)
            || !\is_int($data['tokenVersion'] ?? null)
            || !\is_int($data['sessionStartedAt'] ?? null)
        ) {
            return null;
        }

        return new self($data['userId'], $data['tokenVersion'], $data['sessionStartedAt'], true === ($data['used'] ?? false));
    }
}
