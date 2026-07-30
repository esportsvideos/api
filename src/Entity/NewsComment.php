<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Repository\NewsCommentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NewsCommentRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['news_comment:collection', 'news_comment:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['news_comment:collection'],
            ]
        ),
    ],
)]
class NewsComment implements IdentifiableInterface, UlidableInterface, TimestampableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;

    #[ORM\ManyToOne(targetEntity: News::class, inversedBy: 'comments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['news_comment:collection'])]
    private ?News $news = null;

    /**
     * Author. Set to NULL when the user is deleted; the
     * comment survives and the front renders it as "deleted user".
     */
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['news_comment:collection'])]
    private ?User $user = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['news_comment:collection'])]
    private ?string $comment = null;

    public function getNews(): ?News
    {
        return $this->news;
    }

    public function setNews(?News $news): static
    {
        $this->news = $news;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }
}
