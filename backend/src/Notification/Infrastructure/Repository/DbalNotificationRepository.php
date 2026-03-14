<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Repository;

use App\Notification\Domain\Entity\Notification;
use App\Notification\Domain\Repository\NotificationRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalNotificationRepository implements NotificationRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findByUserId(Uuid $userId, int $page, int $perPage): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM notifications WHERE user_id = :uid ORDER BY created_at DESC LIMIT :l OFFSET :o',
            ['uid' => (string)$userId, 'l' => $perPage, 'o' => ($page - 1) * $perPage]
        );
        return array_map(fn($r) => Notification::create(
            Uuid::fromString($r['user_id']), $r['type'], $r['message'], json_decode($r['payload'] ?? '{}', true)
        ), $rows);
    }

    public function findById(Uuid $id): ?Notification
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM notifications WHERE id = :id', ['id' => (string)$id]);
        return $row ? Notification::create(Uuid::fromString($row['user_id']), $row['type'], $row['message']) : null;
    }

    public function save(Notification $notification): void
    {
        $this->connection->insert('notifications', [
            'id'         => (string)$notification->getId(),
            'user_id'    => (string)$notification->getUserId(),
            'type'       => $notification->getType(),
            'message'    => $notification->getMessage(),
            'payload'    => json_encode($notification->getPayload()),
            'is_read'    => $notification->isRead() ? 1 : 0,
            'created_at' => $notification->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Notification $notification): void
    {
        $this->connection->update('notifications', ['is_read' => 1], ['id' => (string)$notification->getId()]);
    }
}

