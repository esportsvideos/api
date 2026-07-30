<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\DataFixtures\Story\UserStory;
use App\Entity\User;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<User>
 */
final class UserFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return User::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'email' => self::faker()->unique()->safeEmail(),
            'username' => self::faker()->userName(),
            'roles' => ['ROLE_USER'],
            'password' => '$2y$13$voIX8DcKxxfTzz5eR1Xb7OD6tYSfkc7axOa9RLV0mg1QuVWYeZ9s.',
            'firstname' => self::faker()->firstName(),
            'lastname' => self::faker()->lastName(),
            'country' => strtoupper(self::faker()->countryCode()),
        ];
    }

    public function isAdmin(): self
    {
        return $this->with(['roles' => ['ROLE_ADMIN']]);
    }

    /**
     * The pinned admin account, used as the author (createdBy) of fixture data.
     *
     * Requires {@see UserStory} to have been loaded first.
     */
    public static function findAdmin(): User
    {
        return self::find(['email' => UserStory::ADMIN_EMAIL]);
    }
}
