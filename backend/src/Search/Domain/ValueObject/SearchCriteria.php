<?php

declare(strict_types=1);

namespace App\Search\Domain\ValueObject;

final class SearchCriteria
{
    public function __construct(
        public readonly ?string $species = null,
        public readonly ?string $breed = null,
        public readonly ?string $gender = null,
        public readonly ?int $ageMonthsMin = null,
        public readonly ?int $ageMonthsMax = null,
        public readonly ?float $latitude = null,
        public readonly ?float $longitude = null,
        public readonly ?int $radiusKm = null,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}

