<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\NewsCategoryFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Pinned news categories + random filler.
 *
 * The PERFECT category is a stable handle: a known set of news is attached to it
 * so "list news by category" can be asserted deterministically.
 */
#[AsFixture(name: 'news_categories')]
final class NewsCategoryStory extends Story
{
    use PinsUlid;

    // "Perfect" category: all fields set, and the news list-by-category handle.
    public const string PERFECT_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7203';
    public const string PERFECT_NAME = 'News category perfect';

    // Name at the maximum allowed length (255).
    public const string MAX_NAME_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7204';

    // No description.
    public const string NO_DESCRIPTION_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7206';
    public const string NO_DESCRIPTION_NAME = 'News category without description';

    // Very long description.
    public const string LONG_DESCRIPTION_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7207';
    public const string LONG_DESCRIPTION_NAME = 'News category long description';

    public const int NAME_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: categories are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        // The perfect category doubles as the news list-by-category handle.
        $this->createPinned(NewsCategoryFactory::new(), self::PERFECT_ULID, [
            'name' => self::PERFECT_NAME,
            'description' => faker()->paragraph(),
        ]);

        // Name at the max allowed length (255 chars) — boundary case.
        $this->createPinned(NewsCategoryFactory::new(), self::MAX_NAME_ULID, [
            'name' => substr(str_repeat('Very long news category name ', 20), 0, self::NAME_MAX_LENGTH),
        ]);

        $this->createPinned(NewsCategoryFactory::new(), self::NO_DESCRIPTION_ULID, [
            'name' => self::NO_DESCRIPTION_NAME,
            'description' => null,
        ]);

        $this->createPinned(NewsCategoryFactory::new(), self::LONG_DESCRIPTION_ULID, [
            'name' => self::LONG_DESCRIPTION_NAME,
            'description' => faker()->paragraphs(10, true),
        ]);
    }

    private function createRandomFiller(): void
    {
        // Total ~10 categories.
        NewsCategoryFactory::createMany(9);
    }
}
