<?php

declare(strict_types=1);

namespace App\Matching\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class PetMatch
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $petId1,
        private readonly Uuid $petId2,
        private readonly DateTimeImmutable $matchedAt,
    ) {}

    public static function create(Uuid $petId1, Uuid $petId2): self
    {
        return new self(Uuid::generate(), $petId1, $petId2, new DateTimeImmutable());
    }

    public function getId(): Uuid { return $this->id; }
    public function getPetId1(): Uuid { return $this->petId1; }
    public function getPetId2(): Uuid { return $this->petId2; }
    public function getMatchedAt(): DateTimeImmutable { return $this->matchedAt; }
}

