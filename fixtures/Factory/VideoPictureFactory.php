<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\VideoPicture;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<VideoPicture>
 */
final class VideoPictureFactory extends PersistentObjectFactory
{
    private const string URL_TEMPLATE = 'https://picsum.photos/seed/%s/1280/720';

    #[\Override]
    public static function class(): string
    {
        return VideoPicture::class;
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this->afterInstantiate(static function (VideoPicture $picture): void {
            $picture->setUrl(\sprintf(self::URL_TEMPLATE, $picture->getUlid()));
        });
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'video' => VideoFactory::new(),
            'url' => 'https://picsum.photos',
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
