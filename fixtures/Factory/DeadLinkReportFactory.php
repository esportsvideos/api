<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\DeadLinkReport;
use App\Enum\DeadLinkReportStatus;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<DeadLinkReport>
 */
final class DeadLinkReportFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return DeadLinkReport::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'user' => UserFactory::randomOrCreate(),
            'videoLink' => VideoLinkFactory::randomOrCreate(),
            'status' => DeadLinkReportStatus::PENDING,
            'reason' => self::faker()->optional()->sentence(),
        ];
    }
}
