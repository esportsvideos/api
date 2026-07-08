<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\NewsCategoryFactory;
use App\Entity\NewsCategory;
use Symfony\Component\Uid\Ulid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Pinned news categories + random filler.
 *
 * The MAIN category is a stable handle: a known set of news is attached to it
 * so "list news by category" can be asserted deterministically.
 */
#[AsFixture(name: 'news_categories')]
final class NewsCategoryStory extends Story
{
    public const string MAIN_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7203';
    public const string MAIN_NAME = 'Main Category';

    public function build(): void
    {
        $this->createPinnedCategory(self::MAIN_ULID, [
            'name' => self::MAIN_NAME,
        ]);

        // Random filler (total ~10 categories).
        NewsCategoryFactory::createMany(9);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function createPinnedCategory(string $ulid, array $attributes): NewsCategory
    {
        return NewsCategoryFactory::new()
            ->afterInstantiate(static function (NewsCategory $category) use ($ulid): void {
                (new \ReflectionProperty(NewsCategory::class, 'ulid'))->setValue($category, Ulid::fromString($ulid));
            })
            ->create($attributes);
    }
}
