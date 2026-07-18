<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Music;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Music>
 */
final class MusicFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Music::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->unique()->sentence(3),
            'artist' => self::faker()->name(),
            'album' => self::faker()->optional()->sentence(2),
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
