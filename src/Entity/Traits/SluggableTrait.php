<?php

declare(strict_types=1);

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\String\Slugger\AsciiSlugger;

/**
 * A unique, URL-friendly slug used for readable front-end URLs instead of the
 * ULID IRI (e.g. /videos/faker-vs-caps rather than /videos/01H...).
 *
 * The slug is derived from {@see getSlugSource()} (implemented per entity) via
 * Symfony's AsciiSlugger, and generated on persist only when still empty so it
 * stays stable for SEO across later edits.
 *
 * The entity using this trait must declare #[ORM\HasLifecycleCallbacks].
 *
 * Uniqueness is enforced at the DB level (unique index). Collisions on the same
 * source (e.g. two videos titled the same) will fail the insert — resolving
 * them by appending a suffix requires a repository lookup and belongs in a
 * dedicated slugger listener/service, not here.
 */
trait SluggableTrait
{
    #[ORM\Column(length: 255, unique: true, nullable: true)]
    #[Groups(['video:collection', 'game:collection', 'tag:collection', 'player:collection', 'news:collection'])]
    private ?string $slug = null;

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    #[ORM\PrePersist]
    public function generateSlug(): void
    {
        if (null !== $this->slug && '' !== $this->slug) {
            return;
        }

        $source = $this->getSlugSource();
        if ('' === $source) {
            return;
        }

        $this->slug = new AsciiSlugger()->slug($source)->lower()->toString();
    }
}
