<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\PlaylistVideo;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<PlaylistVideo>
 */
final class PlaylistVideoFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return PlaylistVideo::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'playlist' => PlaylistFactory::new(),
            'video' => VideoFactory::randomOrCreate(),
            'position' => 0,
        ];
    }
}
