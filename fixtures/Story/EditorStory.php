<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\EditorFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Deterministic Editor test cases + random filler.
 *
 * Editor is not sluggable, so the stable handles for functional tests are the
 * ULID (the API identifier) and the nickname (unique, indexed).
 */
#[AsFixture(name: 'editors')]
final class EditorStory extends Story
{
    use PinsUlid;

    // "Perfect" editor: all fields set, linked user.
    public const string EDITOR_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf01';
    public const string EDITOR_PERFECT_NICKNAME = 'editor-perfect';

    // No linked user account.
    public const string EDITOR_NO_USER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf02';
    public const string EDITOR_NO_USER_NICKNAME = 'editor-no-user';

    // Nickname at the maximum allowed length (255).
    public const string EDITOR_MAX_NICKNAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf03';

    // Firstname at the maximum allowed length (255).
    public const string EDITOR_MAX_FIRSTNAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf04';

    // Lastname at the maximum allowed length (255).
    public const string EDITOR_MAX_LASTNAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf05';

    // Every field at the maximum allowed length (255).
    public const string EDITOR_MAX_ALL_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaf06';

    public const int NICKNAME_MAX_LENGTH = 255;

    public const int FIRSTNAME_MAX_LENGTH = 255;

    public const int LASTNAME_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: editors are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $this->createPinned(EditorFactory::new(), self::EDITOR_PERFECT_ULID, [
            'nickname' => self::EDITOR_PERFECT_NICKNAME,
            'firstname' => 'Alexandre',
            'lastname' => 'Dupont',
            'user' => UserFactory::find(['email' => UserStory::ADMIN_EMAIL]),
        ]);

        $this->createPinned(EditorFactory::new(), self::EDITOR_NO_USER_ULID, [
            'nickname' => self::EDITOR_NO_USER_NICKNAME,
            'user' => null,
        ]);

        // Nickname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(EditorFactory::new(), self::EDITOR_MAX_NICKNAME_ULID, [
            'nickname' => substr(str_repeat('Very long editor nickname ', 20), 0, self::NICKNAME_MAX_LENGTH),
        ]);

        // Firstname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(EditorFactory::new(), self::EDITOR_MAX_FIRSTNAME_ULID, [
            'nickname' => 'editor-max-firstname',
            'firstname' => substr(str_repeat('Very long firstname ', 20), 0, self::FIRSTNAME_MAX_LENGTH),
        ]);

        // Lastname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(EditorFactory::new(), self::EDITOR_MAX_LASTNAME_ULID, [
            'nickname' => 'editor-max-lastname',
            'lastname' => substr(str_repeat('Very long lastname ', 20), 0, self::LASTNAME_MAX_LENGTH),
        ]);

        // Every field at the max allowed length (255 chars) — combined boundary case.
        $this->createPinned(EditorFactory::new(), self::EDITOR_MAX_ALL_ULID, [
            'nickname' => substr(str_repeat('Very long editor nickname all ', 20), 0, self::NICKNAME_MAX_LENGTH),
            'firstname' => substr(str_repeat('Very long firstname ', 20), 0, self::FIRSTNAME_MAX_LENGTH),
            'lastname' => substr(str_repeat('Very long lastname ', 20), 0, self::LASTNAME_MAX_LENGTH),
        ]);
    }

    private function createRandomFiller(): void
    {
        EditorFactory::createMany(10);
    }
}
