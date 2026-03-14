<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JwtTokenManager
{
    private const ALGORITHM = 'RS256';

    public function __construct(
        private readonly string $privateKey,
        private readonly string $publicKey,
        private readonly int $ttl = 3600,
    ) {}

    public function create(string $userId): string
    {
        $payload = [
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + $this->ttl,
        ];
        return JWT::encode($payload, $this->privateKey, self::ALGORITHM);
    }

    public function decode(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->publicKey, self::ALGORITHM));
        return (array) $decoded;
    }
}

