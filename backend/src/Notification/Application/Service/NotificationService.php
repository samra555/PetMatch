<?php

declare(strict_types=1);

namespace App\Notification\Application\Service;

use App\Notification\Domain\Entity\Notification;
use App\Notification\Domain\Repository\NotificationRepositoryInterface;
use App\Notification\Infrastructure\Channel\MercureChannel;
use App\Shared\Domain\ValueObject\Uuid;

final class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository,
        private readonly MercureChannel $mercureChannel,
    ) {}

    public function notify(Uuid $userId, string $type, string $message, array $payload = []): void
    {
        $notification = Notification::create($userId, $type, $message, $payload);
        $this->notificationRepository->save($notification);
        $this->mercureChannel->send($notification);
    }
}

