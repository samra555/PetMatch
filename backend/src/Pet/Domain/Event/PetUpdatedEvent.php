<?php

declare(strict_types=1);

namespace App\Pet\Domain\Event;

use App\Shared\Domain\Event\DomainEventInterface;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class PetUpdatedEvent implements DomainEventInterface
{
    private readonly DateTimeImmutable $occurredAt;

    public function __construct(public readonly Uuid $petId)
    {
        $this->occurredAt = new DateTimeImmutable();
    }

    public function occurredAt(): DateTimeImmutable { return $this->occurredAt; }
}

