<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Contract\IdentifiableInterface;
use App\Entity\Contract\TimestampableInterface;
use App\Entity\Contract\UlidableInterface;
use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UlidTrait;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
    operations: [
        new Get(
            normalizationContext: [
                'groups' => ['user:collection', 'user:item'],
            ]
        ),
        new GetCollection(
            normalizationContext: [
                'groups' => ['user:collection'],
            ]
        ),
    ],
)]
class User implements IdentifiableInterface, UlidableInterface, TimestampableInterface, UserInterface, PasswordAuthenticatedUserInterface
{
    use IdentifiableTrait;
    use UlidTrait;
    use TimestampableTrait;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(['user:collection'])]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:collection'])]
    private ?string $username = null;

    /**
     * ISO 3166-1 alpha-2 country code.
     */
    #[ORM\Column(length: 2, nullable: true)]
    #[Groups(['user:collection'])]
    private ?string $country = null;

    /**
     * Hashed password. Never exposed through the API.
     */
    #[ORM\Column(length: 255)]
    private ?string $password = null;

    /**
     * @var list<string>
     */
    #[ORM\Column]
    #[Groups(['user:collection'])]
    private array $roles = [];

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['user:collection'])]
    private ?string $firstname = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['user:collection'])]
    private ?string $lastname = null;

    /**
     * Bumped to invalidate every outstanding access/refresh token of this user
     * at once (revoke all sessions). The version is embedded in each token's
     * Redis value; a mismatch rejects the token. Never exposed through the API.
     */
    #[ORM\Column(options: ['default' => 0])]
    private int $tokenVersion = 0;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // Guarantee every user at least has ROLE_USER.
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getTokenVersion(): int
    {
        return $this->tokenVersion;
    }

    /**
     * Revoke all of this user's sessions: every token minted with an earlier
     * version is rejected on next use. Call on password change, ban, or refresh
     * token reuse. The caller is responsible for flushing.
     */
    public function incrementTokenVersion(): static
    {
        ++$this->tokenVersion;

        return $this;
    }

    /**
     * The unique identifier used by the security system: the email.
     */
    public function getUserIdentifier(): string
    {
        \assert(null !== $this->email && '' !== $this->email);

        return $this->email;
    }
}
