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
use App\Repository\PlaylistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PlaylistRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['playlist:collection', 'playlist:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['playlist:collection'],
            ]
        ),
    ],
)]
class Playlist implements IdentifiableInterface, UlidableInterface, TimestampableInterface
{
    use IdentifiableTrait;
    use UlidTrait { __construct as private initUlid; }
    use TimestampableTrait;

    #[ORM\Column(length: 255)]
    #[Groups(['playlist:collection'])]
    private ?string $title = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['playlist:collection'])]
    private ?User $user = null;

    /**
     * @var Collection<int, PlaylistVideo>
     */
    #[ORM\OneToMany(targetEntity: PlaylistVideo::class, mappedBy: 'playlist', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    #[Groups(['playlist:item'])]
    private Collection $items;

    public function __construct()
    {
        $this->initUlid();
        $this->items = new ArrayCollection();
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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, PlaylistVideo>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(PlaylistVideo $item): static
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setPlaylist($this);
        }

        return $this;
    }

    public function removeItem(PlaylistVideo $item): static
    {
        if ($this->items->removeElement($item)) {
            // keep the owning side in sync
            if ($item->getPlaylist() === $this) {
                $item->setPlaylist(null);
            }
        }

        return $this;
    }
}
