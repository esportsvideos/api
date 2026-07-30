<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Pinned accounts + deterministic edge cases + random user filler.
 *
 * The consts (ULID + email) are the stable handles for functional tests.
 */
#[AsFixture(name: 'users')]
final class UserStory extends Story
{
    use PinsUlid;

    // "Perfect" account: all fields set, admin role. Author (createdBy) of fixtures.
    public const string ADMIN_ULID = '019f340f-c408-0141-f8a8-8176ae6aa88e';
    public const string ADMIN_EMAIL = 'admin@esports-videos.com';

    // Plain member account: all fields set, ROLE_USER.
    public const string USER_ULID = '019f340f-c408-0141-f8a8-8176ae6aa88f';
    public const string USER_EMAIL = 'user@esports-videos.com';

    // No country.
    public const string NO_COUNTRY_ULID = '019f340f-c408-0141-f8a8-8176ae6aa890';
    public const string NO_COUNTRY_EMAIL = 'no-country@esports-videos.com';

    // No firstname and no lastname.
    public const string NO_NAME_ULID = '019f340f-c408-0141-f8a8-8176ae6aa891';
    public const string NO_NAME_EMAIL = 'no-name@esports-videos.com';

    // Firstname set, no lastname.
    public const string FIRSTNAME_ONLY_ULID = '019f340f-c408-0141-f8a8-8176ae6aa892';
    public const string FIRSTNAME_ONLY_EMAIL = 'firstname-only@esports-videos.com';

    // Lastname set, no firstname.
    public const string LASTNAME_ONLY_ULID = '019f340f-c408-0141-f8a8-8176ae6aa893';
    public const string LASTNAME_ONLY_EMAIL = 'lastname-only@esports-videos.com';

    // Username at the maximum allowed length (255).
    public const string MAX_USERNAME_ULID = '019f340f-c408-0141-f8a8-8176ae6aa894';
    public const string MAX_USERNAME_EMAIL = 'max-username@esports-videos.com';

    // Firstname at the maximum allowed length (255).
    public const string MAX_FIRSTNAME_ULID = '019f340f-c408-0141-f8a8-8176ae6aa896';
    public const string MAX_FIRSTNAME_EMAIL = 'max-firstname@esports-videos.com';

    // Lastname at the maximum allowed length (255).
    public const string MAX_LASTNAME_ULID = '019f340f-c408-0141-f8a8-8176ae6aa897';
    public const string MAX_LASTNAME_EMAIL = 'max-lastname@esports-videos.com';

    // Every string field at the maximum allowed length (255).
    public const string MAX_ALL_ULID = '019f340f-c408-0141-f8a8-8176ae6aa895';
    public const string MAX_ALL_EMAIL = 'max-all@esports-videos.com';

    public const int USERNAME_MAX_LENGTH = 255;

    public const int FIRSTNAME_MAX_LENGTH = 255;

    public const int LASTNAME_MAX_LENGTH = 255;

    public function build(): void
    {
        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $this->createPinned(UserFactory::new()->isAdmin(), self::ADMIN_ULID, [
            'email' => self::ADMIN_EMAIL,
            'username' => 'admin',
            'country' => 'FR',
            'firstname' => 'admin',
            'lastname' => 'admin',
        ]);

        $this->createPinned(UserFactory::new(), self::USER_ULID, [
            'email' => self::USER_EMAIL,
            'username' => 'user',
            'country' => 'FR',
            'firstname' => 'user',
            'lastname' => 'user',
        ]);

        $this->createPinned(UserFactory::new(), self::NO_COUNTRY_ULID, [
            'email' => self::NO_COUNTRY_EMAIL,
            'username' => 'no-country',
            'country' => null,
        ]);

        $this->createPinned(UserFactory::new(), self::NO_NAME_ULID, [
            'email' => self::NO_NAME_EMAIL,
            'username' => 'no-name',
            'firstname' => null,
            'lastname' => null,
        ]);

        $this->createPinned(UserFactory::new(), self::FIRSTNAME_ONLY_ULID, [
            'email' => self::FIRSTNAME_ONLY_EMAIL,
            'username' => 'firstname-only',
            'firstname' => 'Solo',
            'lastname' => null,
        ]);

        $this->createPinned(UserFactory::new(), self::LASTNAME_ONLY_ULID, [
            'email' => self::LASTNAME_ONLY_EMAIL,
            'username' => 'lastname-only',
            'firstname' => null,
            'lastname' => 'Solo',
        ]);

        // Username at the max allowed length (255 chars) — boundary case.
        $this->createPinned(UserFactory::new(), self::MAX_USERNAME_ULID, [
            'email' => self::MAX_USERNAME_EMAIL,
            'username' => substr(str_repeat('Very long username ', 20), 0, self::USERNAME_MAX_LENGTH),
        ]);

        // Firstname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(UserFactory::new(), self::MAX_FIRSTNAME_ULID, [
            'email' => self::MAX_FIRSTNAME_EMAIL,
            'username' => 'max-firstname',
            'firstname' => substr(str_repeat('Very long firstname ', 20), 0, self::FIRSTNAME_MAX_LENGTH),
        ]);

        // Lastname at the max allowed length (255 chars) — boundary case.
        $this->createPinned(UserFactory::new(), self::MAX_LASTNAME_ULID, [
            'email' => self::MAX_LASTNAME_EMAIL,
            'username' => 'max-lastname',
            'lastname' => substr(str_repeat('Very long lastname ', 20), 0, self::LASTNAME_MAX_LENGTH),
        ]);

        // Every string field at the max allowed length (255 chars) — combined boundary case.
        $this->createPinned(UserFactory::new(), self::MAX_ALL_ULID, [
            'email' => self::MAX_ALL_EMAIL,
            'username' => substr(str_repeat('Very long username all ', 20), 0, self::USERNAME_MAX_LENGTH),
            'firstname' => substr(str_repeat('Very long firstname ', 20), 0, self::FIRSTNAME_MAX_LENGTH),
            'lastname' => substr(str_repeat('Very long lastname ', 20), 0, self::LASTNAME_MAX_LENGTH),
        ]);
    }

    private function createRandomFiller(): void
    {
        UserFactory::createMany(10);
    }
}
