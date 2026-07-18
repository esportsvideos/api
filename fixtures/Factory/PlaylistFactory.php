<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Playlist;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Playlist>
 */
final class PlaylistFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Playlist::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->unique()->sentence(3),
            'user' => UserFactory::randomOrCreate(),
        ];
    }
}
