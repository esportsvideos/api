<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Game;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Game>
 */
final class GameFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Game::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->unique()->text(255),
            'description' => self::faker()->optional()->paragraph(),
            'icon' => null,
            // slug is generated from the name on persist (SluggableTrait).
        ];
    }
}
