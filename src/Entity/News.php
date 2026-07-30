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
use App\Repository\NewsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NewsRepository::class)]
#[ORM\Index(name: 'idx_news_status_date', columns: ['status', 'released_at'])]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['news:collection', 'news:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['news:collection'],
            ]
        ),
    ],
)]
class News implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface, SluggableInterface, PublishableInterface
{
    use IdentifiableTrait;
    use UlidTrait { __construct as private initUlid; }
    use TimestampableTrait;
    use BlameableTrait;
    use SluggableTrait;

    #[ORM\Column(length: 255)]
    #[Groups(['news:collection'])]
    private ?string $title = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['news:collection'])]
    private ?string $content = null;

    #[ORM\Column(type: 'string', length: 20, enumType: PublicationStatus::class, options: ['default' => PublicationStatus::DRAFT->value])]
    #[Groups(['news:collection'])]
    private PublicationStatus $status = PublicationStatus::DRAFT;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[Groups(['news:collection'])]
    private ?\DateTimeImmutable $releasedAt = null;

    #[ORM\ManyToOne(targetEntity: NewsCategory::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['news:collection'])]
    private ?NewsCategory $category = null;

    /**
     * @var Collection<int, NewsComment>
     */
    #[ORM\OneToMany(targetEntity: NewsComment::class, mappedBy: 'news', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['news:item'])]
    private Collection $comments;

    public function __construct()
    {
        $this->initUlid();
        $this->comments = new ArrayCollection();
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

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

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

    public function getReleasedAt(): ?\DateTimeImmutable
    {
        return $this->releasedAt;
    }

    public function setReleasedAt(?\DateTimeImmutable $releasedAt): static
    {
        $this->releasedAt = $releasedAt;

        return $this;
    }

    public function getCategory(): ?NewsCategory
    {
        return $this->category;
    }

    public function setCategory(?NewsCategory $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, NewsComment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(NewsComment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setNews($this);
        }

        return $this;
    }

    public function removeComment(NewsComment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            // keep the owning side in sync
            if ($comment->getNews() === $this) {
                $comment->setNews(null);
            }
        }

        return $this;
    }
}
