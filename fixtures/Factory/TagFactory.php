<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Tag;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Tag>
 */
final class TagFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Tag::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->unique()->text(255),
            'description' => self::faker()->optional()->paragraph(),
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
