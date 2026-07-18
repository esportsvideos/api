<?php

declare(strict_types=1);

namespace App\DataFixtures\Story\Traits;

use App\Entity\Contract\UlidableInterface;
use Symfony\Component\Uid\Ulid;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * Shared helper for stories that pin entities to a fixed ULID.
 *
 * The ULID is private with no setter (immutable identity), so it is assigned
 * by reflection after instantiation — before persist — overriding the random
 * one from the constructor. Fixed ULIDs are stable handles for functional tests.
 */
trait PinsUlid
{
    /**
     * @template T of UlidableInterface
     *
     * @param PersistentObjectFactory<T> $factory
     * @param array<string, mixed>       $attributes
     *
     * @return T
     */
    private function createPinned(PersistentObjectFactory $factory, string $ulid, array $attributes): UlidableInterface
    {
        return $factory
            ->afterInstantiate(static function (UlidableInterface $entity) use ($ulid): void {
                new \ReflectionProperty($entity::class, 'ulid')->setValue($entity, Ulid::fromString($ulid));
            })
            ->create($attributes);
    }
}
