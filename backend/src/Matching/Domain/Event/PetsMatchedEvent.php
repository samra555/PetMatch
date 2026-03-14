<?php

declare(strict_types=1);

namespace App\Matching\Domain\Event;

use App\Shared\Domain\Event\DomainEventInterface;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class PetsMatchedEvent implements DomainEventInterface
{
    private readonly DateTimeImmutable $occurredAt;

    public function __construct(
        public readonly Uuid $matchId,
        public readonly Uuid $petId1,
        public readonly Uuid $petId2,
    ) {
        $this->occurredAt = new DateTimeImmutable();
    }

    public function occurredAt(): DateTimeImmutable { return $this->occurredAt; }
}

