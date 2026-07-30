<?php

declare(strict_types=1);

namespace App\ApiPlatform\Metadata;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Property\Factory\PropertyMetadataFactoryInterface;
use App\Entity\Contract\UlidableInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\TypeInfo\Type;
use Symfony\Component\Uid\Ulid;

/**
 * Declares the `ulid` identifier of {@see UlidableInterface} resources as a
 * {@see Ulid} in the property metadata.
 *
 * PropertyInfo infers the type from the getter ({@see UlidTrait::getUlid()}
 * returns a string so the IRI uses the RFC 4122 form), which hides the real
 * type from API Platform. Without this, the built-in UlidUriVariableTransformer
 * never runs and a malformed ULID in a URI reaches Doctrine, blowing up with a
 * 500 ConversionException instead of a 404.
 */
#[AsDecorator(decorates: 'api_platform.metadata.property.metadata_factory')]
final readonly class UlidPropertyMetadataFactory implements PropertyMetadataFactoryInterface
{
    public function __construct(
        private PropertyMetadataFactoryInterface $decorated,
    ) {
    }

    public function create(string $resourceClass, string $property, array $options = []): ApiProperty
    {
        $propertyMetadata = $this->decorated->create($resourceClass, $property, $options);

        if ('ulid' === $property && is_a($resourceClass, UlidableInterface::class, true)) {
            return $propertyMetadata->withNativeType(Type::object(Ulid::class));
        }

        return $propertyMetadata;
    }
}
