<?php

declare(strict_types=1);

namespace App\Notification\Application\UseCase\MarkRead;

use App\Notification\Domain\Repository\NotificationRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class MarkNotificationReadUseCase
{
    public function __construct(private readonly NotificationRepositoryInterface $notificationRepository) {}

    public function __invoke(MarkNotificationReadRequest $request): void
    {
        $notification = $this->notificationRepository->findById($request->notificationId);
        if ($notification === null) {
            throw new NotFoundException('Notification', (string)$request->notificationId);
        }
        $notification->markAsRead();
        $this->notificationRepository->update($notification);
    }
}

