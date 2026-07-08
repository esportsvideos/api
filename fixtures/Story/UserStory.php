<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\UserFactory;
use App\Entity\User;
use Symfony\Component\Uid\Ulid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Pinned accounts + random user filler.
 *
 * The consts (ULID + email) are the stable handles for functional tests.
 */
#[AsFixture(name: 'users')]
final class UserStory extends Story
{
    public const string ADMIN_ULID = '019f340f-c408-0141-f8a8-8176ae6aa88e';
    public const string ADMIN_EMAIL = 'admin@esports-videos.com';

    public const string USER_ULID = '019f340f-c408-0141-f8a8-8176ae6aa88f';
    public const string USER_EMAIL = 'user@esports-videos.com';

    public function build(): void
    {
        $this->createPinnedUser(self::ADMIN_ULID, [
            'email' => self::ADMIN_EMAIL,
            'nickname' => 'admin',
            'country' => 'FR',
        ], UserFactory::new()->isAdmin());

        $this->createPinnedUser(self::USER_ULID, [
            'email' => self::USER_EMAIL,
            'nickname' => 'user',
            'country' => 'FR',
        ]);

        // Random filler.
        UserFactory::createMany(10);
    }

    /**
     * Create a User with a pinned ULID. The ULID is private with no setter
     * (immutable identity), so it is assigned by reflection after instantiation
     * — before persist — overriding the random one from the constructor.
     *
     * @param array<string, mixed> $attributes
     */
    private function createPinnedUser(string $ulid, array $attributes, ?UserFactory $factory = null): User
    {
        return ($factory ?? UserFactory::new())
            ->afterInstantiate(static function (User $user) use ($ulid): void {
                (new \ReflectionProperty(User::class, 'ulid'))->setValue($user, Ulid::fromString($ulid));
            })
            ->create($attributes);
    }
}
