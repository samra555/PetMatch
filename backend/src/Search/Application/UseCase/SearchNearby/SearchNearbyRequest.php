<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchNearby;

final class SearchNearbyRequest
{
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly int $radiusKm = 10,
        public readonly ?string $species = null,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}

