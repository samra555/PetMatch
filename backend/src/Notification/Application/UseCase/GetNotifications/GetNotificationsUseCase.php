<?php

declare(strict_types=1);

namespace App\Notification\Application\UseCase\GetNotifications;

use App\Notification\Domain\Repository\NotificationRepositoryInterface;

final class GetNotificationsUseCase
{
    public function __construct(private readonly NotificationRepositoryInterface $notificationRepository) {}

    public function __invoke(GetNotificationsRequest $request): GetNotificationsResponse
    {
        $notifications = $this->notificationRepository->findByUserId($request->userId, $request->page, $request->perPage);
        return new GetNotificationsResponse($notifications);
    }
}

