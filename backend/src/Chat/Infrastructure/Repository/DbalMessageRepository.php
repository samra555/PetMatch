<?php

declare(strict_types=1);

namespace App\Chat\Infrastructure\Repository;

use App\Chat\Domain\Entity\Message;
use App\Chat\Domain\Repository\MessageRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalMessageRepository implements MessageRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findByConversationId(Uuid $conversationId, int $page, int $perPage): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM messages WHERE conversation_id = :id ORDER BY sent_at DESC LIMIT :limit OFFSET :offset',
            ['id' => (string)$conversationId, 'limit' => $perPage, 'offset' => ($page - 1) * $perPage]
        );
        return array_map(fn($r) => Message::create(
            Uuid::fromString($r['conversation_id']),
            Uuid::fromString($r['sender_id']),
            $r['content']
        ), $rows);
    }

    public function save(Message $message): void
    {
        $this->connection->insert('messages', [
            'id'              => (string)$message->getId(),
            'conversation_id' => (string)$message->getConversationId(),
            'sender_id'       => (string)$message->getSenderId(),
            'content'         => $message->getContent(),
            'is_read'         => $message->isRead() ? 1 : 0,
            'sent_at'         => $message->getSentAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function markAllRead(Uuid $conversationId, Uuid $readerId): void
    {
        $this->connection->executeStatement(
            'UPDATE messages SET is_read = true WHERE conversation_id = :cid AND sender_id != :rid',
            ['cid' => (string)$conversationId, 'rid' => (string)$readerId]
        );
    }
}

