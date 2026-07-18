<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\PlayerNickname;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<PlayerNickname>
 */
final class PlayerNicknameFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return PlayerNickname::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'nickname' => self::faker()->unique()->userName(),
            'player' => PlayerFactory::new(),
        ];
    }
}
