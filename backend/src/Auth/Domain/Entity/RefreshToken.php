<?php

declare(strict_types=1);

namespace App\Auth\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class RefreshToken
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $userId,
        private readonly string $token,
        private readonly DateTimeImmutable $expiresAt,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Uuid $userId, int $ttlDays = 30): self
    {
        return new self(
            id:        Uuid::generate(),
            userId:    $userId,
            token:     bin2hex(random_bytes(32)),
            expiresAt: new DateTimeImmutable("+{$ttlDays} days"),
            createdAt: new DateTimeImmutable(),
        );
    }

    public function isExpired(): bool
    {
        return $this->expiresAt < new DateTimeImmutable();
    }

    public function getId(): Uuid { return $this->id; }
    public function getUserId(): Uuid { return $this->userId; }
    public function getToken(): string { return $this->token; }
    public function getExpiresAt(): DateTimeImmutable { return $this->expiresAt; }
}

