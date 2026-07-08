<?php

declare(strict_types=1);

namespace App\Entity\Contract;

use App\Entity\User;

interface BlameableInterface
{
    public function getCreatedBy(): ?User;

    public function setCreatedBy(?User $createdBy): static;

    public function getUpdatedBy(): ?User;

    public function setUpdatedBy(?User $updatedBy): static;
}
