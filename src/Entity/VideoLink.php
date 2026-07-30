<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\BlameableInterface;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\BlameableTrait;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Enum\VideoFormat;
use App\Enum\VideoLinkType;
use App\Enum\VideoQuality;
use App\Repository\VideoLinkRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: VideoLinkRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['video_link:collection', 'video_link:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['video_link:collection'],
            ]
        ),
    ],
)]
class VideoLink implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;
    use BlameableTrait;

    #[ORM\ManyToOne(targetEntity: Video::class, inversedBy: 'links')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['video_link:collection'])]
    private ?Video $video = null;

    #[ORM\Column(options: ['default' => 0])]
    #[Groups(['video_link:collection'])]
    private int $clickCount = 0;

    #[ORM\Column(type: 'string', length: 20, enumType: VideoLinkType::class)]
    #[Groups(['video_link:collection'])]
    private ?VideoLinkType $type = null;

    #[ORM\Column(length: 2048)]
    #[Groups(['video_link:collection'])]
    private ?string $link = null;

    /**
     * Direct-download only (null for streaming links).
     */
    #[ORM\Column(type: 'string', length: 10, nullable: true, enumType: VideoQuality::class)]
    #[Groups(['video_link:collection'])]
    private ?VideoQuality $quality = null;

    /**
     * File size in bytes. Direct-download only (null for streaming). Bigint —
     * hydrated as a numeric string to avoid platform int overflow.
     */
    #[ORM\Column(type: 'bigint', nullable: true)]
    #[Groups(['video_link:collection'])]
    private ?string $fileSize = null;

    /**
     * Direct-download only (null for streaming links).
     */
    #[ORM\Column(type: 'string', length: 10, nullable: true, enumType: VideoFormat::class)]
    #[Groups(['video_link:collection'])]
    private ?VideoFormat $format = null;

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
    }

    public function getClickCount(): int
    {
        return $this->clickCount;
    }

    public function setClickCount(int $clickCount): static
    {
        $this->clickCount = $clickCount;

        return $this;
    }

    public function getType(): ?VideoLinkType
    {
        return $this->type;
    }

    public function setType(VideoLinkType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(string $link): static
    {
        $this->link = $link;

        return $this;
    }

    public function getQuality(): ?VideoQuality
    {
        return $this->quality;
    }

    public function setQuality(?VideoQuality $quality): static
    {
        $this->quality = $quality;

        return $this;
    }

    public function getFileSize(): ?string
    {
        return $this->fileSize;
    }

    public function setFileSize(?string $fileSize): static
    {
        $this->fileSize = $fileSize;

        return $this;
    }

    public function getFormat(): ?VideoFormat
    {
        return $this->format;
    }

    public function setFormat(?VideoFormat $format): static
    {
        $this->format = $format;

        return $this;
    }
}
