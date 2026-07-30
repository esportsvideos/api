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
use App\Enum\DeadLinkReportStatus;
use App\Repository\DeadLinkReportRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: DeadLinkReportRepository::class)]
#[ORM\Index(name: 'idx_dead_link_report_status', columns: ['status'])]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['dead_link_report:collection', 'dead_link_report:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['dead_link_report:collection'],
            ]
        ),
    ],
)]
class DeadLinkReport implements IdentifiableInterface, UlidableInterface, TimestampableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;

    /**
     * Reporter. Set to NULL on user deletion; the report is kept for
     * moderation history.
     */
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['dead_link_report:collection'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: VideoLink::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['dead_link_report:collection'])]
    private ?VideoLink $videoLink = null;

    #[ORM\Column(type: 'string', length: 10, enumType: DeadLinkReportStatus::class, options: ['default' => DeadLinkReportStatus::PENDING->value])]
    #[Groups(['dead_link_report:collection'])]
    private DeadLinkReportStatus $status = DeadLinkReportStatus::PENDING;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['dead_link_report:collection'])]
    private ?string $reason = null;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getVideoLink(): ?VideoLink
    {
        return $this->videoLink;
    }

    public function setVideoLink(?VideoLink $videoLink): static
    {
        $this->videoLink = $videoLink;

        return $this;
    }

    public function getStatus(): DeadLinkReportStatus
    {
        return $this->status;
    }

    public function setStatus(DeadLinkReportStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason;

        return $this;
    }
}
