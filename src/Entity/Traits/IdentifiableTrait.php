<?php

declare(strict_types=1);

namespace App\Entity\Traits;

use ApiPlatform\Metadata\ApiProperty;
use Doctrine\ORM\Mapping as ORM;

/**
 * Internal integer primary key: small FKs, sequential inserts, never leaked
 * through the API.
 *
 * Entities that need a public, API-facing identifier compose this with
 * {@see UlidTrait}. Pure join/link entities (association tables) can use this
 * alone — they have no standalone public identity.
 */
trait IdentifiableTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[ApiProperty(identifier: false)]
    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }
}
