<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Discover;

use App\Shared\Domain\ValueObject\Uuid;

final class DiscoverRequest
{
    public function __construct(
        public readonly Uuid $petId,
        public readonly ?string $species = null,
        public readonly int $limit = 10,
    ) {}
}

