<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\UlidTrait;
use App\Repository\PlayerNicknameRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PlayerNicknameRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_player_nickname', columns: ['player_id', 'nickname'])]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['player_nickname:collection', 'player_nickname:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['player_nickname:collection'],
            ]
        ),
    ],
)]
class PlayerNickname implements IdentifiableInterface, UlidableInterface
{
    use IdentifiableTrait;
    use UlidTrait;

    #[ORM\ManyToOne(targetEntity: Player::class, inversedBy: 'nicknames')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['player_nickname:collection'])]
    private ?Player $player = null;

    #[ORM\Column(length: 255)]
    #[Groups(['player_nickname:collection'])]
    private ?string $nickname = null;

    public function getPlayer(): ?Player
    {
        return $this->player;
    }

    public function setPlayer(?Player $player): static
    {
        $this->player = $player;

        return $this;
    }

    public function getNickname(): ?string
    {
        return $this->nickname;
    }

    public function setNickname(string $nickname): static
    {
        $this->nickname = $nickname;

        return $this;
    }
}
