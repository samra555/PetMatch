<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\Register;

final class RegisterRequest
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly string $name,
        public readonly string $code,
    ) {}
}

