<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\TagFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic Tag test cases + random filler.
 *
 * The public consts (ULID + slug) are the stable handles for functional tests:
 * fetch by slug (unique, indexed) or by ULID (the API identifier).
 */
#[AsFixture(name: 'tags')]
final class TagStory extends Story
{
    use PinsUlid;

    // "Perfect" tag: name + description set.
    public const string TAG_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccac01';
    public const string TAG_PERFECT_SLUG = 'tag-perfect';

    // No description.
    public const string TAG_NO_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccac02';
    public const string TAG_NO_DESCRIPTION_SLUG = 'tag-no-description';

    // Name at the maximum allowed length (255).
    public const string TAG_MAX_NAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccac03';
    public const string TAG_MAX_NAME_SLUG = 'tag-max-name';

    // Very long description.
    public const string TAG_LONG_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccac04';
    public const string TAG_LONG_DESCRIPTION_SLUG = 'tag-long-description';

    // Slug at the maximum allowed length (255). Fetch by ULID.
    public const string TAG_MAX_SLUG_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccac05';

    public const int NAME_MAX_LENGTH = 255;

    public const int SLUG_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: tags are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $this->createPinned(TagFactory::new(), self::TAG_PERFECT_ULID, [
            'name' => 'Tag perfect',
            'slug' => self::TAG_PERFECT_SLUG,
            'description' => faker()->paragraph(),
        ]);

        $this->createPinned(TagFactory::new(), self::TAG_NO_DESCRIPTION_ULID, [
            'name' => 'Tag without description',
            'slug' => self::TAG_NO_DESCRIPTION_SLUG,
            'description' => null,
        ]);

        // Name at the max allowed length (255 chars) — boundary case.
        $this->createPinned(TagFactory::new(), self::TAG_MAX_NAME_ULID, [
            'name' => substr(str_repeat('Very long tag name ', 20), 0, self::NAME_MAX_LENGTH),
            'slug' => self::TAG_MAX_NAME_SLUG,
            'description' => faker()->paragraph(),
        ]);

        $this->createPinned(TagFactory::new(), self::TAG_LONG_DESCRIPTION_ULID, [
            'name' => 'Tag long description',
            'slug' => self::TAG_LONG_DESCRIPTION_SLUG,
            'description' => faker()->paragraphs(10, true),
        ]);

        // Slug at the max allowed length (255 chars) — column boundary case.
        $this->createPinned(TagFactory::new(), self::TAG_MAX_SLUG_ULID, [
            'name' => 'Tag max slug',
            'slug' => substr(str_repeat('very-long-tag-slug-', 20), 0, self::SLUG_MAX_LENGTH),
            'description' => faker()->paragraph(),
        ]);
    }

    private function createRandomFiller(): void
    {
        TagFactory::createMany(10);
    }
}
