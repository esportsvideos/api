<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Traits\IdentifiableTrait;
use App\Repository\VideoMusicRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideoMusicRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_video_music', columns: ['video_id', 'music_id'])]
class VideoMusic implements IdentifiableInterface
{
    use IdentifiableTrait;

    #[ORM\ManyToOne(targetEntity: Video::class, inversedBy: 'videoMusics')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Video $video = null;

    #[ORM\ManyToOne(targetEntity: Music::class, inversedBy: 'videoMusics')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Music $music = null;

    #[ORM\Column(options: ['default' => 0])]
    private int $position = 0;

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
    }

    public function getMusic(): ?Music
    {
        return $this->music;
    }

    public function setMusic(?Music $music): static
    {
        $this->music = $music;

        return $this;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }
}
