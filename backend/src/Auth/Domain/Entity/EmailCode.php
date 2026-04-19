<?php

declare(strict_types=1);

namespace App\Auth\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class EmailCode
{
    private function __construct(
        private readonly Uuid $id,
        private readonly string $email,
        private readonly string $code,
        private readonly string $purpose, // 'login' | 'register'
        private int $attempts,
        private readonly int $maxAttempts,
        private bool $used,
        private readonly DateTimeImmutable $expiresAt,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(string $email, string $purpose, int $ttlMinutes = 10, int $maxAttempts = 5): self
    {
        return new self(
            id:          Uuid::generate(),
            email:       strtolower(trim($email)),
            code:        str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            purpose:     $purpose,
            attempts:    0,
            maxAttempts: $maxAttempts,
            used:        false,
            expiresAt:   new DateTimeImmutable("+{$ttlMinutes} minutes"),
            createdAt:   new DateTimeImmutable(),
        );
    }

    public static function hydrate(
        Uuid $id,
        string $email,
        string $code,
        string $purpose,
        int $attempts,
        int $maxAttempts,
        bool $used,
        DateTimeImmutable $expiresAt,
        DateTimeImmutable $createdAt,
    ): self {
        return new self($id, $email, $code, $purpose, $attempts, $maxAttempts, $used, $expiresAt, $createdAt);
    }

    public function isExpired(): bool
    {
        return $this->expiresAt < new DateTimeImmutable();
    }

    public function isUsed(): bool
    {
        return $this->used;
    }

    public function hasAttemptsLeft(): bool
    {
        return $this->attempts < $this->maxAttempts;
    }

    public function matches(string $code): bool
    {
        return hash_equals($this->code, $code);
    }

    public function incrementAttempts(): void
    {
        $this->attempts++;
    }

    public function markUsed(): void
    {
        $this->used = true;
    }

    public function getId(): Uuid { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function getCode(): string { return $this->code; }
    public function getPurpose(): string { return $this->purpose; }
    public function getAttempts(): int { return $this->attempts; }
    public function getMaxAttempts(): int { return $this->maxAttempts; }
    public function getExpiresAt(): DateTimeImmutable { return $this->expiresAt; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

