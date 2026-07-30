<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\BlameableInterface;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\BlameableTrait;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Repository\NewsCategoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NewsCategoryRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['news_category:collection', 'news_category:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['news_category:collection'],
            ]
        ),
    ],
)]
class NewsCategory implements IdentifiableInterface, UlidableInterface, TimestampableInterface, BlameableInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;
    use BlameableTrait;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(['news_category:collection'])]
    private ?string $name = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['news_category:collection'])]
    private ?string $description = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }
}
