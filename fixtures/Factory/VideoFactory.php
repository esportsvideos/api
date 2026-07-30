<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Video;
use App\Enum\PublicationStatus;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Video>
 */
final class VideoFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Video::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->unique()->sentence(4),
            'description' => self::faker()->optional()->paragraph(),
            'duration' => self::faker()->numberBetween(30, 7200),
            'releasedAt' => \DateTimeImmutable::createFromInterface(self::faker()->dateTimeBetween('-1 year')),
            'status' => PublicationStatus::PUBLISHED,
            'publishedBy' => UserFactory::findAdmin(),
            'category' => VideoCategoryFactory::randomOrCreate(),
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
