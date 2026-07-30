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
use App\Repository\MusicRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: MusicRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['music:collection', 'music:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['music:collection'],
            ]
        ),
    ],
)]
class Music implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface
{
    use IdentifiableTrait;
    use UlidTrait { __construct as private initUlid; }
    use TimestampableTrait;
    use BlameableTrait;

    #[ORM\Column(length: 255)]
    #[Groups(['music:collection'])]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    #[Groups(['music:collection'])]
    private ?string $artist = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['music:collection'])]
    private ?string $album = null;

    /**
     * @var Collection<int, VideoMusic>
     */
    #[ORM\OneToMany(targetEntity: VideoMusic::class, mappedBy: 'music', orphanRemoval: true)]
    private Collection $videoMusics;

    public function __construct()
    {
        $this->initUlid();
        $this->videoMusics = new ArrayCollection();
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getArtist(): ?string
    {
        return $this->artist;
    }

    public function setArtist(string $artist): static
    {
        $this->artist = $artist;

        return $this;
    }

    public function getAlbum(): ?string
    {
        return $this->album;
    }

    public function setAlbum(?string $album): static
    {
        $this->album = $album;

        return $this;
    }

    /**
     * @return Collection<int, VideoMusic>
     */
    public function getVideoMusics(): Collection
    {
        return $this->videoMusics;
    }

    public function addVideoMusic(VideoMusic $videoMusic): static
    {
        if (!$this->videoMusics->contains($videoMusic)) {
            $this->videoMusics->add($videoMusic);
            $videoMusic->setMusic($this);
        }

        return $this;
    }

    public function removeVideoMusic(VideoMusic $videoMusic): static
    {
        if ($this->videoMusics->removeElement($videoMusic) && $videoMusic->getMusic() === $this) {
            // keep the owning side in sync
            $videoMusic->setMusic(null);
        }

        return $this;
    }
}
