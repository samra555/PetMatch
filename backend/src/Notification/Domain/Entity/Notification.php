<?php

declare(strict_types=1);

namespace App\Notification\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Notification
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $userId,
        private readonly string $type,
        private readonly string $message,
        private readonly array $payload,
        private bool $isRead,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Uuid $userId, string $type, string $message, array $payload = []): self
    {
        return new self(Uuid::generate(), $userId, $type, $message, $payload, false, new DateTimeImmutable());
    }

    public function markAsRead(): void { $this->isRead = true; }

    public function getId(): Uuid { return $this->id; }
    public function getUserId(): Uuid { return $this->userId; }
    public function getType(): string { return $this->type; }
    public function getMessage(): string { return $this->message; }
    public function getPayload(): array { return $this->payload; }
    public function isRead(): bool { return $this->isRead; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

