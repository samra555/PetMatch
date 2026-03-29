<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\RequestCode;

final class RequestCodeRequest
{
    public function __construct(
        public readonly string $email,
        public readonly string $purpose, // 'login' | 'register'
    ) {}
}

