<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Unmatch;

use App\Shared\Domain\ValueObject\Uuid;

final class UnmatchRequest
{
    public function __construct(
        public readonly Uuid $matchId,
        public readonly Uuid $requesterId,
    ) {}
}

