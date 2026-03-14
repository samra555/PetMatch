<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Channel;

use App\Notification\Domain\Entity\Notification;

final class FirebaseChannel
{
    public function __construct(private readonly string $serverKey) {}

    public function send(Notification $notification, string $fcmToken): void
    {
        // TODO: implement Firebase Cloud Messaging push notification
    }
}

