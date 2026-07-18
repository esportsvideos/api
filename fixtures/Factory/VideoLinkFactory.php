<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\VideoLink;
use App\Enum\VideoFormat;
use App\Enum\VideoLinkType;
use App\Enum\VideoQuality;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<VideoLink>
 */
final class VideoLinkFactory extends PersistentObjectFactory
{
    /**
     * Fake but controlled link base — never a real/insecure external URL. The
     * link's own ULID is appended in {@see initialize()} once it is known.
     */
    private const string LINK_BASE = 'https://www.esports-videos.com/fake-link/';

    #[\Override]
    public static function class(): string
    {
        return VideoLink::class;
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this->afterInstantiate(static function (VideoLink $videoLink): void {
            $videoLink->setLink(self::LINK_BASE.$videoLink->getUlid());
        });
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'video' => VideoFactory::new(),
            'type' => VideoLinkType::STREAMING,
            'link' => self::LINK_BASE,
            'clickCount' => self::faker()->numberBetween(0, 5000),
            'quality' => null,
            'fileSize' => null,
            'format' => null,
            'createdBy' => UserFactory::findAdmin(),
        ];
    }

    /**
     * A direct-download link: carries quality, file size and format.
     */
    public function directDownload(): self
    {
        return $this->with([
            'type' => VideoLinkType::DIRECT_LINK,
            'quality' => self::faker()->randomElement(VideoQuality::cases()),
            'fileSize' => (string) self::faker()->numberBetween(50_000_000, 8_000_000_000),
            'format' => self::faker()->randomElement(VideoFormat::cases()),
        ]);
    }
}
