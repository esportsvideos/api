<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\PlayerNickname;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PlayerNickname>
 */
class PlayerNicknameRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PlayerNickname::class);
    }
}
