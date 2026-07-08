<?php

declare(strict_types=1);

namespace App\Entity\Traits;

use ApiPlatform\Metadata\ApiProperty;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UlidType;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Ulid;

/**
 * Public, API-facing identifier (ULID) used as the API Platform identifier and
 * IRI, kept separate from the internal {@see IdentifiableTrait} primary key.
 *
 * The ULID is initialised on construction so it is available before persist
 * (fixtures, tests). Entities needing their own constructor must alias this
 * one, e.g.:
 *
 *     use UlidTrait { __construct as private initUlid; }
 *
 *     public function __construct()
 *     {
 *         $this->initUlid();
 *         $this->comments = new ArrayCollection();
 *     }
 */
trait UlidTrait
{
    #[ORM\Column(type: UlidType::NAME, unique: true)]
    #[ApiProperty(identifier: true)]
    private Ulid $ulid;

    public function __construct()
    {
        $this->ulid = new Ulid();
    }

    /**
     * RFC 4122 (UUID) string form — the API identifier, IRI and `ulid` field.
     *
     * API Platform builds the IRI from this getter's return value, so it must
     * be the string form (an Ulid object would render as base32 in the IRI).
     */
    #[Groups(['identifiable:read'])]
    public function getUlid(): string
    {
        return $this->ulid->toRfc4122();
    }

    /**
     * The underlying Ulid object, for internal use (comparisons, fixtures).
     */
    public function getUlidObject(): Ulid
    {
        return $this->ulid;
    }
}
