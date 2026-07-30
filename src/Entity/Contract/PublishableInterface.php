<?php

declare(strict_types=1);

namespace App\Entity\Contract;

use App\Enum\PublicationStatus;

/**
 * Entities going through a draft/published/archived lifecycle.
 *
 * Implementing resources are filtered by PublishableVisibilityExtension:
 * users without ROLE_ADMIN only see published items whose release date has
 * passed (or is null). The Doctrine fields must be named `status` and
 * `releasedAt`, as the extension filters on those field names.
 */
interface PublishableInterface
{
    public function getStatus(): PublicationStatus;

    public function setStatus(PublicationStatus $status): static;

    public function getReleasedAt(): ?\DateTimeImmutable;
}
