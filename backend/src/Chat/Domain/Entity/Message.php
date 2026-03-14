<?php

declare(strict_types=1);

namespace App\Chat\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Message
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $conversationId,
        private readonly Uuid $senderId,
        private readonly string $content,
        private bool $isRead,
        private readonly DateTimeImmutable $sentAt,
    ) {}

    public static function create(Uuid $conversationId, Uuid $senderId, string $content): self
    {
        return new self(Uuid::generate(), $conversationId, $senderId, $content, false, new DateTimeImmutable());
    }

    public function markAsRead(): void { $this->isRead = true; }

    public function getId(): Uuid { return $this->id; }
    public function getConversationId(): Uuid { return $this->conversationId; }
    public function getSenderId(): Uuid { return $this->senderId; }
    public function getContent(): string { return $this->content; }
    public function isRead(): bool { return $this->isRead; }
    public function getSentAt(): DateTimeImmutable { return $this->sentAt; }
}

