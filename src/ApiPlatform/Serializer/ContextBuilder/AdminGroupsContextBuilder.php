<?php

declare(strict_types=1);

namespace App\ApiPlatform\Serializer\ContextBuilder;

use ApiPlatform\State\SerializerContextBuilderInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\HttpFoundation\Request;

/**
 * Grants ROLE_ADMIN users the `admin:`-prefixed variant of every serialization
 * group active on the request (e.g. `news:collection` => `admin:news:collection`),
 * exposing admin-only fields on any resource without per-resource wiring.
 */
#[AsDecorator(decorates: 'api_platform.serializer.context_builder')]
final readonly class AdminGroupsContextBuilder implements SerializerContextBuilderInterface
{
    public function __construct(
        private SerializerContextBuilderInterface $decorated,
        private Security $security,
    ) {
    }

    public function createFromRequest(Request $request, bool $normalization, ?array $extractedAttributes = null): array
    {
        $context = $this->decorated->createFromRequest($request, $normalization, $extractedAttributes);

        if (isset($context['groups']) && \is_array($context['groups']) && true === $normalization && $this->security->isGranted('ROLE_ADMIN')) {
            $context['groups'] = array_merge(
                $context['groups'],
                array_map(static fn ($group) => 'admin:'.$group, $context['groups'])
            );
        }

        return $context;
    }
}
