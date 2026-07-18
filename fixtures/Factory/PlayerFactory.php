<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Player;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Player>
 */
final class PlayerFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Player::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'mainNickname' => self::faker()->unique()->userName(),
            'firstname' => self::faker()->firstName(),
            'lastname' => self::faker()->lastName(),
            'country' => strtoupper(self::faker()->countryCode()),
            'user' => null,
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
