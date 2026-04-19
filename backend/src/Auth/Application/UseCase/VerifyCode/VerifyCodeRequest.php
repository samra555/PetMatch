<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\VerifyCode;

final class VerifyCodeRequest
{
    public function __construct(
        public readonly string $email,
        public readonly string $code,
        public readonly string $purpose, // 'login' | 'register'
        public readonly ?string $name = null, // обязателен для register
    ) {}
}

