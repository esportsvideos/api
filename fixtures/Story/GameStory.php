<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\GameFactory;
use App\Entity\Game;
use Symfony\Component\Uid\Ulid;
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

    public const int NAME_MAX_LENGTH = 255;

    public function build(): void
    {
        // --- Deterministic test cases -------------------------------------

        $this->createPinnedGame(self::GAME_PERFECT_ULID, [
            'name' => 'Game perfect',
            'slug' => self::GAME_PERFECT_SLUG,
            'description' => faker()->paragraph(),
            'icon' => 'game-perfect.png',
        ]);

        $this->createPinnedGame(self::GAME_NO_DESCRIPTION_ULID, [
            'name' => 'Game without description',
            'slug' => self::GAME_NO_DESCRIPTION_SLUG,
            'description' => null,
            'icon' => 'game-no-description.png',
        ]);

        $this->createPinnedGame(self::GAME_NO_ICON_ULID, [
            'name' => 'Game without icon',
            'slug' => self::GAME_NO_ICON_SLUG,
            'description' => faker()->paragraph(),
            'icon' => null,
        ]);

        // Name at the max allowed length (255 chars) — boundary case.
        $this->createPinnedGame(self::GAME_MAX_NAME_ULID, [
            'name' => substr(str_repeat('Very long game name ', 20), 0, self::NAME_MAX_LENGTH),
            'slug' => self::GAME_MAX_NAME_SLUG,
            'description' => faker()->paragraph(),
            'icon' => null,
        ]);

        $this->createPinnedGame(self::GAME_LONG_DESCRIPTION_ULID, [
            'name' => 'Game long description',
            'slug' => self::GAME_LONG_DESCRIPTION_SLUG,
            'description' => faker()->paragraphs(10, true),
            'icon' => 'game-long-description.png',
        ]);

        // --- Random filler ------------------------------------------------

        GameFactory::createMany(10);
    }

    /**
     * Create a Game with a pinned ULID. The ULID is private with no setter
     * (immutable identity), so it is assigned by reflection after instantiation
     * — before persist — overriding the random one from the constructor.
     *
     * @param array<string, mixed> $attributes
     */
    private function createPinnedGame(string $ulid, array $attributes): Game
    {
        return GameFactory::new()
            ->afterInstantiate(static function (Game $game) use ($ulid): void {
                (new \ReflectionProperty(Game::class, 'ulid'))->setValue($game, Ulid::fromString($ulid));
            })
            ->create($attributes);
    }
}
