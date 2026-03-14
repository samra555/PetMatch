<?php

declare(strict_types=1);

namespace App\Notification\Application\UseCase\GetNotifications;

use App\Shared\Domain\ValueObject\Uuid;

final class GetNotificationsRequest
{
    public function __construct(
        public readonly Uuid $userId,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}

