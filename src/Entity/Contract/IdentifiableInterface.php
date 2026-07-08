<?php

declare(strict_types=1);

namespace App\Entity\Contract;

interface IdentifiableInterface
{
    /**
     * Internal, database-only identifier. Never exposed through the API.
     */
    public function getId(): ?int;
}
