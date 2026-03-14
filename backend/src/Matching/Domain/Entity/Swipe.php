<?php

declare(strict_types=1);

namespace App\Matching\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Swipe
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $swiperId,
        private readonly Uuid $targetPetId,
        private readonly bool $liked,
        private readonly DateTimeImmutable $swipedAt,
    ) {}

    public static function create(Uuid $swiperId, Uuid $targetPetId, bool $liked): self
    {
        return new self(Uuid::generate(), $swiperId, $targetPetId, $liked, new DateTimeImmutable());
    }

    public function getId(): Uuid { return $this->id; }
    public function getSwiperId(): Uuid { return $this->swiperId; }
    public function getTargetPetId(): Uuid { return $this->targetPetId; }
    public function isLiked(): bool { return $this->liked; }
}

