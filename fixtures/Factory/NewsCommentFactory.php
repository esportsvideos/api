<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\NewsComment;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<NewsComment>
 */
final class NewsCommentFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return NewsComment::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'news' => NewsFactory::new(),
            'user' => UserFactory::randomOrCreate(),
            'comment' => self::faker()->paragraph(),
        ];
    }
}
