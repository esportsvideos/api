<?php

declare(strict_types=1);

namespace App\Entity\Contract;

use Symfony\Component\Uid\Ulid;

interface UlidableInterface
{
    /**
     * Public, API-facing identifier (RFC 4122 string form).
     */
    public function getUlid(): string;

    /**
     * The underlying Ulid object, for internal use.
     */
    public function getUlidObject(): Ulid;
}
