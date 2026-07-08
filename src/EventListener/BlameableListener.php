<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\Contract\BlameableInterface;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Populates createdBy/updatedBy on {@see BlameableInterface} entities from the
 * currently authenticated user.
 *
 * Runs on onFlush so it covers both inserts and updates in a single pass and
 * can recompute changesets after mutating the entities. When there is no
 * authenticated user (CLI, fixtures, anonymous requests) it does nothing, so
 * the fields stay null.
 */
#[AsDoctrineListener(event: Events::onFlush)]
final readonly class BlameableListener
{
    public function __construct(private Security $security)
    {
    }

    public function onFlush(OnFlushEventArgs $args): void
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return;
        }

        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();

        foreach ($uow->getScheduledEntityInsertions() as $entity) {
            if (!$entity instanceof BlameableInterface) {
                continue;
            }

            if (null === $entity->getCreatedBy()) {
                $entity->setCreatedBy($user);
            }

            $entity->setUpdatedBy($user);

            $uow->recomputeSingleEntityChangeSet($em->getClassMetadata($entity::class), $entity);
        }

        foreach ($uow->getScheduledEntityUpdates() as $entity) {
            if (!$entity instanceof BlameableInterface) {
                continue;
            }

            $entity->setUpdatedBy($user);

            $uow->recomputeSingleEntityChangeSet($em->getClassMetadata($entity::class), $entity);
        }
    }
}
