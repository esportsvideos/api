<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\VideoCategory;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<VideoCategory>
 */
final class VideoCategoryFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return VideoCategory::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->unique()->words(3, true),
            'description' => self::faker()->optional()->paragraph(),
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
