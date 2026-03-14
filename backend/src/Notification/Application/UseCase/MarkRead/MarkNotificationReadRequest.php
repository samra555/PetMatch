<?php

declare(strict_types=1);

namespace App\Notification\Application\UseCase\MarkRead;

use App\Shared\Domain\ValueObject\Uuid;

final class MarkNotificationReadRequest
{
    public function __construct(public readonly Uuid $notificationId, public readonly Uuid $userId) {}
}

