<?php

declare(strict_types=1);

namespace App\Chat\Domain\Repository;

use App\Chat\Domain\Entity\Message;
use App\Shared\Domain\ValueObject\Uuid;

interface MessageRepositoryInterface
{
    public function findByConversationId(Uuid $conversationId, int $page, int $perPage): array;
    public function save(Message $message): void;
    public function markAllRead(Uuid $conversationId, Uuid $readerId): void;
}

