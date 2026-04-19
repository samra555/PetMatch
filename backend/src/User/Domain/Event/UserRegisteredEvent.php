<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\Shared\Domain\Event\DomainEventInterface;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

/**
 * Событие: новый пользователь зарегистрировался (через OTP или пароль).
 *
 * TODO: добавить обработчики (#[AsMessageHandler]):
 *   - Notification/Application/Listener/OnUserRegisteredWelcome.php  — приветственное письмо
 *   - (опционально) Analytics/Listener/OnUserRegisteredTrack.php      — метрики регистраций
 */
final class UserRegisteredEvent implements DomainEventInterface
{
    private readonly DateTimeImmutable $occurredAt;

    public function __construct(public readonly Uuid $userId)
    {
        $this->occurredAt = new DateTimeImmutable();
    }

    public function occurredAt(): DateTimeImmutable { return $this->occurredAt; }
}

