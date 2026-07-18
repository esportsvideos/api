<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\VideoMusic;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<VideoMusic>
 */
final class VideoMusicFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return VideoMusic::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'video' => VideoFactory::new(),
            'music' => MusicFactory::randomOrCreate(),
            'position' => 0,
        ];
    }
}
