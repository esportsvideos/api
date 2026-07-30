<?php

declare(strict_types=1);

namespace App\ApiPlatform\Doctrine\Orm\Extension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryItemExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\Contract\BlameableInterface;
use App\Entity\Contract\PublishableInterface;
use App\Entity\User;
use App\Enum\PublicationStatus;
use Doctrine\ORM\QueryBuilder;
use Psr\Clock\ClockInterface;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Hides non-published {@see PublishableInterface} resources from users without ROLE_ADMIN,
 * both in collections (filtered out) and on items (a draft or archived resource is a 404).
 * A published resource whose releasedAt is still in the future is hidden too.
 *
 * An authenticated user still sees their own resources whatever the status
 * or release date (ownership through {@see BlameableInterface}::getCreatedBy),
 * but nobody else's drafts.
 */
final readonly class PublishableVisibilityExtension implements QueryCollectionExtensionInterface, QueryItemExtensionInterface
{
    public function __construct(
        private Security $security,
        private ClockInterface $clock,
    ) {
    }

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $this->addWhere($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    public function applyToItem(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, array $identifiers, ?Operation $operation = null, array $context = []): void
    {
        $this->addWhere($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    private function addWhere(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass): void
    {
        if (!is_a($resourceClass, PublishableInterface::class, true) || $this->security->isGranted('ROLE_ADMIN')) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $statusParameter = $queryNameGenerator->generateParameterName('status');
        $nowParameter = $queryNameGenerator->generateParameterName('now');
        $user = $this->security->getUser();

        $publiclyVisible = \sprintf(
            '%1$s.status = :%2$s AND (%1$s.releasedAt IS NULL OR %1$s.releasedAt <= :%3$s)',
            $alias,
            $statusParameter,
            $nowParameter
        );

        if ($user instanceof User && is_a($resourceClass, BlameableInterface::class, true)) {
            $userParameter = $queryNameGenerator->generateParameterName('currentUser');
            $queryBuilder
                ->andWhere(\sprintf('(%s) OR %s.createdBy = :%s', $publiclyVisible, $alias, $userParameter))
                ->setParameter($userParameter, $user);
        } else {
            $queryBuilder->andWhere($publiclyVisible);
        }

        $queryBuilder
            ->setParameter($statusParameter, PublicationStatus::PUBLISHED)
            ->setParameter($nowParameter, $this->clock->now());
    }
}
