<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\News;
use App\Enum\NewsStatus;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<News>
 */
final class NewsFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return News::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->unique()->sentence(4),
            'content' => self::faker()->paragraphs(3, true),
            'status' => NewsStatus::DRAFT,
            'releasedAt' => null,
            'category' => NewsCategoryFactory::randomOrCreate(),
            // slug is generated from the title on persist (SluggableTrait).
        ];
    }
}
