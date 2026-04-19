<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Security;

use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use Symfony\Component\Security\Core\User\UserInterface;

final class SecurityUser implements UserInterface
{
    public function __construct(private readonly User $user) {}

    public function getDomainUser(): User
    {
        return $this->user;
    }

    /** Возвращает Uuid — совместимо со всеми Use Cases и контроллерами */
    public function getId(): Uuid
    {
        return $this->user->getId();
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->user->getId();
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void {}
}

