<?php

declare(strict_types=1);

namespace App\Chat\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Conversation
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $matchId,
        private readonly Uuid $petId1,
        private readonly Uuid $petId2,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Uuid $matchId, Uuid $petId1, Uuid $petId2): self
    {
        return new self(Uuid::generate(), $matchId, $petId1, $petId2, new DateTimeImmutable());
    }

    public function getId(): Uuid { return $this->id; }
    public function getMatchId(): Uuid { return $this->matchId; }
    public function getPetId1(): Uuid { return $this->petId1; }
    public function getPetId2(): Uuid { return $this->petId2; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

