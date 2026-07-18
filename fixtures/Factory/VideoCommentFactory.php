<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\VideoComment;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<VideoComment>
 */
final class VideoCommentFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return VideoComment::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'video' => VideoFactory::new(),
            'user' => UserFactory::randomOrCreate(),
            'comment' => self::faker()->paragraph(),
        ];
    }
}
