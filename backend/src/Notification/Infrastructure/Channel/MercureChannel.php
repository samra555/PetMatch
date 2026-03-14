<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Channel;

use App\Notification\Domain\Entity\Notification;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

final class MercureChannel
{
    public function __construct(private readonly HubInterface $hub) {}

    public function send(Notification $notification): void
    {
        $this->hub->publish(new Update(
            topics: [sprintf('/users/%s/notifications', $notification->getUserId())],
            data: json_encode(['type' => $notification->getType(), 'message' => $notification->getMessage()])
        ));
    }
}

