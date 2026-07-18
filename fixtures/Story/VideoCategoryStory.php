<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\VideoCategoryFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic VideoCategory test cases + random filler.
 *
 * VideoCategory is not sluggable, so the stable handles for functional tests are
 * the ULID (the API identifier) and the name (unique, indexed).
 */
#[AsFixture(name: 'video_categories')]
final class VideoCategoryStory extends Story
{
    use PinsUlid;

    // "Perfect" category: name + description set.
    public const string VIDEO_CATEGORY_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccae01';
    public const string VIDEO_CATEGORY_PERFECT_NAME = 'Video category perfect';

    // No description.
    public const string VIDEO_CATEGORY_NO_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccae02';
    public const string VIDEO_CATEGORY_NO_DESCRIPTION_NAME = 'Video category without description';

    // Name at the maximum allowed length (255).
    public const string VIDEO_CATEGORY_MAX_NAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccae03';

    // Very long description.
    public const string VIDEO_CATEGORY_LONG_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccae04';
    public const string VIDEO_CATEGORY_LONG_DESCRIPTION_NAME = 'Video category long description';

    // Both fields at max: name at 255 + very long description.
    public const string VIDEO_CATEGORY_MAX_ALL_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccae05';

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
        $this->createPinned(VideoCategoryFactory::new(), self::VIDEO_CATEGORY_PERFECT_ULID, [
            'name' => self::VIDEO_CATEGORY_PERFECT_NAME,
            'description' => faker()->paragraph(),
        ]);

        $this->createPinned(VideoCategoryFactory::new(), self::VIDEO_CATEGORY_NO_DESCRIPTION_ULID, [
            'name' => self::VIDEO_CATEGORY_NO_DESCRIPTION_NAME,
            'description' => null,
        ]);

        // Name at the max allowed length (255 chars) — boundary case.
        $this->createPinned(VideoCategoryFactory::new(), self::VIDEO_CATEGORY_MAX_NAME_ULID, [
            'name' => substr(str_repeat('Very long video category name ', 20), 0, self::NAME_MAX_LENGTH),
            'description' => faker()->paragraph(),
        ]);

        $this->createPinned(VideoCategoryFactory::new(), self::VIDEO_CATEGORY_LONG_DESCRIPTION_ULID, [
            'name' => self::VIDEO_CATEGORY_LONG_DESCRIPTION_NAME,
            'description' => faker()->paragraphs(10, true),
        ]);

        // Both fields at max: name at 255 chars + very long description.
        $this->createPinned(VideoCategoryFactory::new(), self::VIDEO_CATEGORY_MAX_ALL_ULID, [
            'name' => substr(str_repeat('Very long video category name all ', 20), 0, self::NAME_MAX_LENGTH),
            'description' => faker()->paragraphs(10, true),
        ]);
    }

    private function createRandomFiller(): void
    {
        VideoCategoryFactory::createMany(10);
    }
}
