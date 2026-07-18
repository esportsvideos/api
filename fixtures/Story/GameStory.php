<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\GameFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic Game test cases + random filler.
 *
 * The public consts (ULID + slug) are the stable handles for functional tests:
 * fetch by slug (unique, indexed) or by ULID (the API identifier).
 */
#[AsFixture(name: 'games')]
final class GameStory extends Story
{
    use PinsUlid;

    // "Perfect" game: name + description + icon all set.
    public const string GAME_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab01';
    public const string GAME_PERFECT_SLUG = 'game-perfect';

    // No description.
    public const string GAME_NO_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab02';
    public const string GAME_NO_DESCRIPTION_SLUG = 'game-no-description';

    // No icon.
    public const string GAME_NO_ICON_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab03';
    public const string GAME_NO_ICON_SLUG = 'game-no-icon';

    // Name at the maximum allowed length (255).
    public const string GAME_MAX_NAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab04';
    public const string GAME_MAX_NAME_SLUG = 'game-max-name';

    // Very long description.
    public const string GAME_LONG_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab05';
    public const string GAME_LONG_DESCRIPTION_SLUG = 'game-long-description';

    // Icon pointing to a broken/nonexistent file (broken-image rendering).
    public const string GAME_WRONG_ICON_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab06';
    public const string GAME_WRONG_ICON_SLUG = 'game-wrong-icon';

    // Slug at the maximum allowed length (255). Fetch by ULID.
    public const string GAME_MAX_SLUG_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccab07';

    public const int NAME_MAX_LENGTH = 255;

    public const int SLUG_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: games are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $this->createPinned(GameFactory::new(), self::GAME_PERFECT_ULID, [
            'name' => 'Game perfect',
            'slug' => self::GAME_PERFECT_SLUG,
            'description' => faker()->paragraph(),
            'icon' => 'game-perfect.png',
        ]);

        $this->createPinned(GameFactory::new(), self::GAME_NO_DESCRIPTION_ULID, [
            'name' => 'Game without description',
            'slug' => self::GAME_NO_DESCRIPTION_SLUG,
            'description' => null,
            'icon' => 'game-no-description.png',
        ]);

        $this->createPinned(GameFactory::new(), self::GAME_NO_ICON_ULID, [
            'name' => 'Game without icon',
            'slug' => self::GAME_NO_ICON_SLUG,
            'description' => faker()->paragraph(),
            'icon' => null,
        ]);

        // Name at the max allowed length (255 chars) — boundary case.
        $this->createPinned(GameFactory::new(), self::GAME_MAX_NAME_ULID, [
            'name' => substr(str_repeat('Very long game name ', 20), 0, self::NAME_MAX_LENGTH),
            'slug' => self::GAME_MAX_NAME_SLUG,
            'description' => faker()->paragraph(),
            'icon' => null,
        ]);

        $this->createPinned(GameFactory::new(), self::GAME_LONG_DESCRIPTION_ULID, [
            'name' => 'Game long description',
            'slug' => self::GAME_LONG_DESCRIPTION_SLUG,
            'description' => faker()->paragraphs(10, true),
            'icon' => 'game-long-description.png',
        ]);

        // Icon referencing a file that does not exist — broken-image edge case.
        $this->createPinned(GameFactory::new(), self::GAME_WRONG_ICON_ULID, [
            'name' => 'Game wrong icon',
            'slug' => self::GAME_WRONG_ICON_SLUG,
            'description' => faker()->paragraph(),
            'icon' => 'does-not-exist.png',
        ]);

        // Slug at the max allowed length (255 chars) — column boundary case.
        $this->createPinned(GameFactory::new(), self::GAME_MAX_SLUG_ULID, [
            'name' => 'Game max slug',
            'slug' => substr(str_repeat('very-long-game-slug-', 20), 0, self::SLUG_MAX_LENGTH),
            'description' => faker()->paragraph(),
        ]);
    }

    private function createRandomFiller(): void
    {
        GameFactory::createMany(10);
    }
}
