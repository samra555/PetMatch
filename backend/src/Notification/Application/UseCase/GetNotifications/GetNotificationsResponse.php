<?php

declare(strict_types=1);

namespace App\Notification\Application\UseCase\GetNotifications;

final class GetNotificationsResponse
{
    public function __construct(private readonly array $notifications) {}

    public function toArray(): array
    {
        return array_map(fn($n) => [
            'id'         => (string)$n->getId(),
            'type'       => $n->getType(),
            'message'    => $n->getMessage(),
            'is_read'    => $n->isRead(),
            'created_at' => $n->getCreatedAt()->format(\DateTimeInterface::ATOM),
        ], $this->notifications);
    }
}

