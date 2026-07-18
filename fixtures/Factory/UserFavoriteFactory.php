<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\UserFavorite;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<UserFavorite>
 */
final class UserFavoriteFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return UserFavorite::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'user' => UserFactory::randomOrCreate(),
            'video' => VideoFactory::randomOrCreate(),
        ];
    }
}
