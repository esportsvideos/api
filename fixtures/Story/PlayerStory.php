<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\PlayerFactory;
use App\DataFixtures\Factory\PlayerNicknameFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic Player test cases + random filler.
 *
 * The public consts (ULID + slug) are the stable handles for functional tests:
 * fetch by slug (unique, indexed) or by ULID (the API identifier).
 */
#[AsFixture(name: 'players')]
final class PlayerStory extends Story
{
    use PinsUlid;

    // "Perfect" player: all fields set, linked user, several nicknames.
    public const string PLAYER_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad01';
    public const string PLAYER_PERFECT_SLUG = 'player-perfect';

    // No linked user account.
    public const string PLAYER_NO_USER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad02';
    public const string PLAYER_NO_USER_SLUG = 'player-no-user';

    // No nicknames.
    public const string PLAYER_NO_NICKNAMES_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad03';
    public const string PLAYER_NO_NICKNAMES_SLUG = 'player-no-nicknames';

    // Many nicknames (pagination / listing).
    public const string PLAYER_MANY_NICKNAMES_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad04';
    public const string PLAYER_MANY_NICKNAMES_SLUG = 'player-many-nicknames';

    // No name at all (mainNickname/firstname/lastname null → slug stays null).
    public const string PLAYER_NO_NAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad05';

    // mainNickname at the maximum allowed length (255).
    public const string PLAYER_MAX_NICKNAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad06';
    public const string PLAYER_MAX_NICKNAME_SLUG = 'player-max-nickname';

    // Firstname set, lastname null.
    public const string PLAYER_FIRSTNAME_ONLY_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad07';
    public const string PLAYER_FIRSTNAME_ONLY_SLUG = 'player-firstname-only';

    // Lastname set, firstname null.
    public const string PLAYER_LASTNAME_ONLY_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad08';
    public const string PLAYER_LASTNAME_ONLY_SLUG = 'player-lastname-only';

    // Has a PlayerNickname at the maximum allowed length (255).
    public const string PLAYER_MAX_NICKNAME_ENTRY_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad09';
    public const string PLAYER_MAX_NICKNAME_ENTRY_SLUG = 'player-max-nickname-entry';

    // Slug at the maximum allowed length (255). Fetch by ULID.
    public const string PLAYER_MAX_SLUG_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccad0a';

    public const int PLAYER_MANY_NICKNAMES_COUNT = 12;

    public const int SLUG_MAX_LENGTH = 255;

    public const int MAIN_NICKNAME_MAX_LENGTH = 255;

    public const int NICKNAME_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: players are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $perfect = $this->createPinned(PlayerFactory::new(), self::PLAYER_PERFECT_ULID, [
            'mainNickname' => 'Player perfect',
            'slug' => self::PLAYER_PERFECT_SLUG,
            'firstname' => 'Lee',
            'lastname' => 'Sang-hyeok',
            'country' => 'KR',
            'user' => UserFactory::find(['email' => UserStory::USER_EMAIL]),
        ]);
        PlayerNicknameFactory::createMany(3, ['player' => $perfect]);

        $this->createPinned(PlayerFactory::new(), self::PLAYER_NO_USER_ULID, [
            'mainNickname' => 'Player without user',
            'slug' => self::PLAYER_NO_USER_SLUG,
            'user' => null,
        ]);

        $this->createPinned(PlayerFactory::new(), self::PLAYER_NO_NICKNAMES_ULID, [
            'mainNickname' => 'Player without nicknames',
            'slug' => self::PLAYER_NO_NICKNAMES_SLUG,
        ]);

        $manyNicknames = $this->createPinned(PlayerFactory::new(), self::PLAYER_MANY_NICKNAMES_ULID, [
            'mainNickname' => 'Player with many nicknames',
            'slug' => self::PLAYER_MANY_NICKNAMES_SLUG,
        ]);
        PlayerNicknameFactory::createMany(self::PLAYER_MANY_NICKNAMES_COUNT, ['player' => $manyNicknames]);

        // No name at all — mainNickname null, so the slug stays null (edge case).
        $this->createPinned(PlayerFactory::new(), self::PLAYER_NO_NAME_ULID, [
            'mainNickname' => null,
            'firstname' => null,
            'lastname' => null,
            'country' => null,
        ]);

        // mainNickname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(PlayerFactory::new(), self::PLAYER_MAX_NICKNAME_ULID, [
            'mainNickname' => substr(str_repeat('Very long player nickname ', 20), 0, self::MAIN_NICKNAME_MAX_LENGTH),
            'slug' => self::PLAYER_MAX_NICKNAME_SLUG,
        ]);

        // Firstname set, lastname null.
        $this->createPinned(PlayerFactory::new(), self::PLAYER_FIRSTNAME_ONLY_ULID, [
            'mainNickname' => 'Player firstname only',
            'slug' => self::PLAYER_FIRSTNAME_ONLY_SLUG,
            'firstname' => 'Faker',
            'lastname' => null,
        ]);

        // Lastname set, firstname null.
        $this->createPinned(PlayerFactory::new(), self::PLAYER_LASTNAME_ONLY_ULID, [
            'mainNickname' => 'Player lastname only',
            'slug' => self::PLAYER_LASTNAME_ONLY_SLUG,
            'firstname' => null,
            'lastname' => 'Caps',
        ]);

        // Has a nickname entry at the max allowed length (255 chars) — boundary case.
        $maxNicknameEntry = $this->createPinned(PlayerFactory::new(), self::PLAYER_MAX_NICKNAME_ENTRY_ULID, [
            'mainNickname' => 'Player max nickname entry',
            'slug' => self::PLAYER_MAX_NICKNAME_ENTRY_SLUG,
        ]);
        PlayerNicknameFactory::createOne([
            'player' => $maxNicknameEntry,
            'nickname' => substr(str_repeat('Very long nickname ', 20), 0, self::NICKNAME_MAX_LENGTH),
        ]);

        // Slug at the max allowed length (255 chars) — column boundary case.
        $this->createPinned(PlayerFactory::new(), self::PLAYER_MAX_SLUG_ULID, [
            'mainNickname' => 'Player max slug',
            'slug' => substr(str_repeat('very-long-player-slug-', 20), 0, self::SLUG_MAX_LENGTH),
        ]);
    }

    private function createRandomFiller(): void
    {
        $players = PlayerFactory::createMany(10);
        PlayerNicknameFactory::createMany(20, fn (): array => [
            'player' => faker()->randomElement($players),
        ]);
    }
}
