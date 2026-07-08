<?php

declare(strict_types=1);

namespace App\Entity\Contract;

interface SluggableInterface
{
    public function getSlug(): ?string;

    public function setSlug(?string $slug): static;

    /**
     * The human-readable source string the slug is derived from
     * (e.g. a title or name). May be empty when no source is set yet.
     */
    public function getSlugSource(): string;
}
