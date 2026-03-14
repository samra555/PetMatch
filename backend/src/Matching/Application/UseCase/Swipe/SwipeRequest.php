<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Swipe;

use App\Shared\Domain\ValueObject\Uuid;

final class SwipeRequest
{
    public function __construct(
        public readonly Uuid $swiperId,
        public readonly Uuid $targetPetId,
        public readonly bool $liked,
    ) {}
}

