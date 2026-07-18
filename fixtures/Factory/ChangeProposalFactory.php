<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\ChangeProposal;
use App\Enum\ChangeProposalAction;
use App\Enum\ChangeProposalEntityType;
use App\Enum\ChangeProposalStatus;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<ChangeProposal>
 */
final class ChangeProposalFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return ChangeProposal::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'user' => UserFactory::randomOrCreate(),
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => self::faker()->randomElement(ChangeProposalEntityType::cases()),
            'entityUlid' => null,
            'payload' => [
                'title' => self::faker()->sentence(4),
                'description' => self::faker()->paragraph(),
            ],
            'status' => ChangeProposalStatus::PENDING,
            'reviewedAt' => null,
            'reviewedBy' => null,
            'reviewComment' => null,
        ];
    }
}
