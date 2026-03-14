<?php

declare(strict_types=1);

namespace App\User\Application\UseCase\UpdateProfile;

use App\User\Domain\Entity\User;

final class UpdateProfileResponse
{
    public function __construct(private readonly User $user) {}

    public function toArray(): array
    {
        return [
            'id'   => (string) $this->user->getId(),
            'name' => $this->user->getName(),
        ];
    }
}

