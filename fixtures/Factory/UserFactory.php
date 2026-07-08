<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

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
            'nickname' => self::faker()->userName(),
            'roles' => ['ROLE_USER'],
            // Placeholder, NOT a real hash. Auth tests must set/hash their own.
            'password' => 'password',
            'firstname' => self::faker()->firstName(),
            'lastname' => self::faker()->lastName(),
            'country' => strtoupper(self::faker()->countryCode()),
        ];
    }

    public function isAdmin(): self
    {
        return $this->with(['roles' => ['ROLE_ADMIN']]);
    }
}
