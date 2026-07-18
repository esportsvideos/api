<?php

declare(strict_types=1);

namespace App\DataFixtures\Factory;

use App\Entity\Editor;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Editor>
 */
final class EditorFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Editor::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'nickname' => self::faker()->unique()->userName(),
            'firstname' => self::faker()->firstName(),
            'lastname' => self::faker()->lastName(),
            'user' => null,
            'createdBy' => UserFactory::findAdmin(),
        ];
    }
}
