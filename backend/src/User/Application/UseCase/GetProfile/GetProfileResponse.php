<?php

declare(strict_types=1);

namespace App\User\Application\UseCase\GetProfile;

use App\User\Domain\Entity\User;

final class GetProfileResponse
{
    public function __construct(private readonly User $user) {}

    public function toArray(): array
    {
        return [
            'id'         => (string) $this->user->getId(),
            'email'      => (string) $this->user->getEmail(),
            'name'       => $this->user->getName(),
            'avatar_url' => $this->user->getAvatarUrl(),
            'created_at' => $this->user->getCreatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}

