<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\NewsCategory;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<NewsCategory>
 */
final class NewsCategoryFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return NewsCategory::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->unique()->words(3, true),
            'description' => self::faker()->paragraph(),
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
