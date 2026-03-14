<?php

declare(strict_types=1);

namespace App\Notification\Domain\Repository;

use App\Notification\Domain\Entity\Notification;
use App\Shared\Domain\ValueObject\Uuid;

interface NotificationRepositoryInterface
{
    public function findByUserId(Uuid $userId, int $page, int $perPage): array;
    public function findById(Uuid $id): ?Notification;
    public function save(Notification $notification): void;
    public function update(Notification $notification): void;
}

