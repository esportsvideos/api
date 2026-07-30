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
use App\Enum\ChangeProposalAction;
use App\Enum\ChangeProposalEntityType;
use App\Enum\ChangeProposalStatus;
use App\Repository\ChangeProposalRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ChangeProposalRepository::class)]
#[ORM\Index(name: 'idx_proposal_entity', columns: ['entity_type', 'entity_ulid'])]
#[ORM\Index(name: 'idx_proposal_status', columns: ['status'])]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['change_proposal:collection', 'change_proposal:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['change_proposal:collection'],
            ]
        ),
    ],
)]
class ChangeProposal implements IdentifiableInterface, UlidableInterface, TimestampableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['change_proposal:collection'])]
    private ?User $user = null;

    #[ORM\Column(type: 'string', length: 10, enumType: ChangeProposalAction::class)]
    #[Groups(['change_proposal:collection'])]
    private ?ChangeProposalAction $action = null;

    #[ORM\Column(length: 20, enumType: ChangeProposalEntityType::class)]
    #[Groups(['change_proposal:collection'])]
    private ?ChangeProposalEntityType $entityType = null;

    /**
     * Public ULID (RFC 4122 string) of the target entity. Null for a create
     * proposal, which has no target yet. Stored as the ULID — never the
     * internal int id — so the API/front can reference it.
     */
    #[ORM\Column(length: 36, nullable: true)]
    #[Groups(['change_proposal:collection'])]
    private ?string $entityUlid = null;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['change_proposal:collection'])]
    private ?array $payload = null;

    #[ORM\Column(type: 'string', length: 10, enumType: ChangeProposalStatus::class, options: ['default' => ChangeProposalStatus::PENDING->value])]
    #[Groups(['change_proposal:collection'])]
    private ChangeProposalStatus $status = ChangeProposalStatus::PENDING;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[Groups(['change_proposal:collection'])]
    private ?\DateTimeImmutable $reviewedAt = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['change_proposal:collection'])]
    private ?User $reviewedBy = null;

    /**
     * Reviewer's note explaining the decision — especially a rejection.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['change_proposal:collection'])]
    private ?string $reviewComment = null;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getAction(): ?ChangeProposalAction
    {
        return $this->action;
    }

    public function setAction(ChangeProposalAction $action): static
    {
        $this->action = $action;

        return $this;
    }

    public function getEntityType(): ?ChangeProposalEntityType
    {
        return $this->entityType;
    }

    public function setEntityType(ChangeProposalEntityType $entityType): static
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function getEntityUlid(): ?string
    {
        return $this->entityUlid;
    }

    public function setEntityUlid(?string $entityUlid): static
    {
        $this->entityUlid = $entityUlid;

        return $this;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getPayload(): ?array
    {
        return $this->payload;
    }

    /**
     * @param array<string, mixed>|null $payload
     */
    public function setPayload(?array $payload): static
    {
        $this->payload = $payload;

        return $this;
    }

    public function getStatus(): ChangeProposalStatus
    {
        return $this->status;
    }

    public function setStatus(ChangeProposalStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getReviewedAt(): ?\DateTimeImmutable
    {
        return $this->reviewedAt;
    }

    public function setReviewedAt(?\DateTimeImmutable $reviewedAt): static
    {
        $this->reviewedAt = $reviewedAt;

        return $this;
    }

    public function getReviewedBy(): ?User
    {
        return $this->reviewedBy;
    }

    public function setReviewedBy(?User $reviewedBy): static
    {
        $this->reviewedBy = $reviewedBy;

        return $this;
    }

    public function getReviewComment(): ?string
    {
        return $this->reviewComment;
    }

    public function setReviewComment(?string $reviewComment): static
    {
        $this->reviewComment = $reviewComment;

        return $this;
    }
}
