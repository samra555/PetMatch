<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\RefreshToken;

final class RefreshTokenRequest
{
    public function __construct(public readonly string $refreshToken) {}
}

