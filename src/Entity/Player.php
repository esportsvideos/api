<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\BlameableInterface;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\SluggableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\BlameableTrait;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\SluggableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Repository\PlayerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PlayerRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['player:collection', 'player:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['player:collection'],
            ]
        ),
    ],
)]
class Player implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface, SluggableInterface
{
    use IdentifiableTrait;
    use UlidTrait { __construct as private initUlid; }
    use TimestampableTrait;
    use BlameableTrait;
    use SluggableTrait;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['player:collection'])]
    private ?string $mainNickname = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['player:collection'])]
    private ?string $firstname = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['player:collection'])]
    private ?string $lastname = null;

    /**
     * ISO 3166-1 alpha-2 country code.
     */
    #[ORM\Column(length: 2, nullable: true)]
    #[Groups(['player:collection'])]
    private ?string $country = null;

    #[ORM\OneToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(unique: true, nullable: true, onDelete: 'SET NULL')]
    #[Groups(['player:collection'])]
    private ?User $user = null;

    /**
     * @var Collection<int, PlayerNickname>
     */
    #[ORM\OneToMany(targetEntity: PlayerNickname::class, mappedBy: 'player', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['player:item'])]
    private Collection $nicknames;

    /**
     * @var Collection<int, Video>
     */
    #[ORM\ManyToMany(targetEntity: Video::class, mappedBy: 'players')]
    private Collection $videos;

    public function __construct()
    {
        $this->initUlid();
        $this->nicknames = new ArrayCollection();
        $this->videos = new ArrayCollection();
    }

    public function getSlugSource(): string
    {
        return (string) $this->mainNickname;
    }

    public function getMainNickname(): ?string
    {
        return $this->mainNickname;
    }

    public function setMainNickname(?string $mainNickname): static
    {
        $this->mainNickname = $mainNickname;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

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
     * @return Collection<int, PlayerNickname>
     */
    public function getNicknames(): Collection
    {
        return $this->nicknames;
    }

    public function addNickname(PlayerNickname $nickname): static
    {
        if (!$this->nicknames->contains($nickname)) {
            $this->nicknames->add($nickname);
            $nickname->setPlayer($this);
        }

        return $this;
    }

    public function removeNickname(PlayerNickname $nickname): static
    {
        if ($this->nicknames->removeElement($nickname)) {
            // keep the owning side in sync
            if ($nickname->getPlayer() === $this) {
                $nickname->setPlayer(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Video>
     */
    public function getVideos(): Collection
    {
        return $this->videos;
    }

    public function addVideo(Video $video): static
    {
        if (!$this->videos->contains($video)) {
            $this->videos->add($video);
            $video->addPlayer($this);
        }

        return $this;
    }

    public function removeVideo(Video $video): static
    {
        if ($this->videos->removeElement($video)) {
            $video->removePlayer($this);
        }

        return $this;
    }
}
