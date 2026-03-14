<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\Shared\Domain\Event\DomainEventInterface;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class UserRegisteredEvent implements DomainEventInterface
{
    private readonly DateTimeImmutable $occurredAt;

    public function __construct(public readonly Uuid $userId)
    {
        $this->occurredAt = new DateTimeImmutable();
    }

    public function occurredAt(): DateTimeImmutable { return $this->occurredAt; }
}

