<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\Register;

final class RegisterResponse
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
    ) {}

    public function toArray(): array
    {
        return ['user_id' => $this->userId, 'email' => $this->email];
    }
}

