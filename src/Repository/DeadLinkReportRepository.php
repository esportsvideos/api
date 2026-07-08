<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\DeadLinkReport;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DeadLinkReport>
 */
class DeadLinkReportRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DeadLinkReport::class);
    }
}
