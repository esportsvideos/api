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
use App\Repository\VideoPictureRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: VideoPictureRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['video_picture:collection', 'video_picture:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['video_picture:collection'],
            ]
        ),
    ],
)]
class VideoPicture implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;
    use BlameableTrait;

    #[ORM\ManyToOne(targetEntity: Video::class, inversedBy: 'pictures')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['video_picture:collection'])]
    private ?Video $video = null;

    #[ORM\Column(length: 2048)]
    #[Groups(['video_picture:collection'])]
    private ?string $url = null;

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }
}
