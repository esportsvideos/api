<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\BlameableInterface;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\PublishableInterface;
use App\Entity\Contract\SluggableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\BlameableTrait;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\SluggableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Enum\PublicationStatus;
use App\Repository\VideoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: VideoRepository::class)]
#[ORM\Index(name: 'idx_video_status_date', columns: ['status', 'released_at'])]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['video:collection', 'video:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['video:collection'],
            ]
        ),
    ],
)]
class Video implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface, SluggableInterface, PublishableInterface
{
    use IdentifiableTrait;
    use UlidTrait { __construct as private initUlid; }
    use TimestampableTrait;
    use BlameableTrait;
    use SluggableTrait;

    #[ORM\Column(length: 255)]
    #[Groups(['video:collection'])]
    private ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['video:item'])]
    private ?string $description = null;

    /**
     * Duration in seconds.
     */
    #[ORM\Column]
    #[Groups(['video:item'])]
    private ?int $duration = null;

    /**
     * When the video itself was released/produced, as opposed to the
     * createdAt audit timestamp of the row.
     */
    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['video:item'])]
    private ?\DateTimeImmutable $releasedAt = null;

    #[ORM\Column(type: 'string', length: 20, enumType: PublicationStatus::class, options: ['default' => PublicationStatus::DRAFT->value])]
    #[Groups(['video:item'])]
    private PublicationStatus $status = PublicationStatus::DRAFT;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['video:item'])]
    private ?User $publishedBy = null;

    #[ORM\ManyToOne(targetEntity: VideoCategory::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['video:item'])]
    private ?VideoCategory $category = null;

    /**
     * @var Collection<int, Tag>
     */
    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'videos')]
    #[Groups(['video:item'])]
    private Collection $tags;

    /**
     * @var Collection<int, Player>
     */
    #[ORM\ManyToMany(targetEntity: Player::class, inversedBy: 'videos')]
    #[Groups(['video:item'])]
    private Collection $players;

    /**
     * @var Collection<int, Game>
     */
    #[ORM\ManyToMany(targetEntity: Game::class, inversedBy: 'videos')]
    #[Groups(['video:item'])]
    private Collection $games;

    /**
     * @var Collection<int, Editor>
     */
    #[ORM\ManyToMany(targetEntity: Editor::class, inversedBy: 'videos')]
    #[Groups(['video:item'])]
    private Collection $editors;

    /**
     * @var Collection<int, VideoLink>
     */
    #[ORM\OneToMany(targetEntity: VideoLink::class, mappedBy: 'video', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['video:item'])]
    private Collection $links;

    /**
     * @var Collection<int, VideoComment>
     */
    #[ORM\OneToMany(targetEntity: VideoComment::class, mappedBy: 'video', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['video:item'])]
    private Collection $comments;

    /**
     * @var Collection<int, VideoMusic>
     */
    #[ORM\OneToMany(targetEntity: VideoMusic::class, mappedBy: 'video', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    #[Groups(['video:item'])]
    private Collection $videoMusics;

    /**
     * @var Collection<int, VideoPicture>
     */
    #[ORM\OneToMany(targetEntity: VideoPicture::class, mappedBy: 'video', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['video:item'])]
    private Collection $pictures;

    public function __construct()
    {
        $this->initUlid();
        $this->tags = new ArrayCollection();
        $this->players = new ArrayCollection();
        $this->games = new ArrayCollection();
        $this->editors = new ArrayCollection();
        $this->links = new ArrayCollection();
        $this->comments = new ArrayCollection();
        $this->videoMusics = new ArrayCollection();
        $this->pictures = new ArrayCollection();
    }

    public function getSlugSource(): string
    {
        return (string) $this->title;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getReleasedAt(): ?\DateTimeImmutable
    {
        return $this->releasedAt;
    }

    public function setReleasedAt(\DateTimeImmutable $releasedAt): static
    {
        $this->releasedAt = $releasedAt;

        return $this;
    }

    public function getStatus(): PublicationStatus
    {
        return $this->status;
    }

    public function setStatus(PublicationStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPublishedBy(): ?User
    {
        return $this->publishedBy;
    }

    public function setPublishedBy(?User $publishedBy): static
    {
        $this->publishedBy = $publishedBy;

        return $this;
    }

    public function getCategory(): ?VideoCategory
    {
        return $this->category;
    }

    public function setCategory(?VideoCategory $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, Tag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(Tag $tag): static
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
            $tag->addVideo($this);
        }

        return $this;
    }

    public function removeTag(Tag $tag): static
    {
        if ($this->tags->removeElement($tag)) {
            $tag->removeVideo($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Player>
     */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    public function addPlayer(Player $player): static
    {
        if (!$this->players->contains($player)) {
            $this->players->add($player);
            $player->addVideo($this);
        }

        return $this;
    }

    public function removePlayer(Player $player): static
    {
        if ($this->players->removeElement($player)) {
            $player->removeVideo($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Game>
     */
    public function getGames(): Collection
    {
        return $this->games;
    }

    public function addGame(Game $game): static
    {
        if (!$this->games->contains($game)) {
            $this->games->add($game);
            $game->addVideo($this);
        }

        return $this;
    }

    public function removeGame(Game $game): static
    {
        if ($this->games->removeElement($game)) {
            $game->removeVideo($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Editor>
     */
    public function getEditors(): Collection
    {
        return $this->editors;
    }

    public function addEditor(Editor $editor): static
    {
        if (!$this->editors->contains($editor)) {
            $this->editors->add($editor);
            $editor->addVideo($this);
        }

        return $this;
    }

    public function removeEditor(Editor $editor): static
    {
        if ($this->editors->removeElement($editor)) {
            $editor->removeVideo($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, VideoLink>
     */
    public function getLinks(): Collection
    {
        return $this->links;
    }

    public function addLink(VideoLink $link): static
    {
        if (!$this->links->contains($link)) {
            $this->links->add($link);
            $link->setVideo($this);
        }

        return $this;
    }

    public function removeLink(VideoLink $link): static
    {
        if ($this->links->removeElement($link)) {
            // keep the owning side in sync
            if ($link->getVideo() === $this) {
                $link->setVideo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, VideoComment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(VideoComment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setVideo($this);
        }

        return $this;
    }

    public function removeComment(VideoComment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            // keep the owning side in sync
            if ($comment->getVideo() === $this) {
                $comment->setVideo(null);
            }
        }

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
            $videoMusic->setVideo($this);
        }

        return $this;
    }

    public function removeVideoMusic(VideoMusic $videoMusic): static
    {
        if ($this->videoMusics->removeElement($videoMusic)) {
            // keep the owning side in sync
            if ($videoMusic->getVideo() === $this) {
                $videoMusic->setVideo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, VideoPicture>
     */
    public function getPictures(): Collection
    {
        return $this->pictures;
    }

    public function addPicture(VideoPicture $picture): static
    {
        if (!$this->pictures->contains($picture)) {
            $this->pictures->add($picture);
            $picture->setVideo($this);
        }

        return $this;
    }

    public function removePicture(VideoPicture $picture): static
    {
        if ($this->pictures->removeElement($picture)) {
            // keep the owning side in sync
            if ($picture->getVideo() === $this) {
                $picture->setVideo(null);
            }
        }

        return $this;
    }
}
