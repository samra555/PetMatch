<?php

declare(strict_types=1);

namespace App\Search\Domain\Repository;

use App\Search\Domain\ValueObject\SearchCriteria;
use App\Shared\Application\DTO\PaginatedResult;

interface SearchRepositoryInterface
{
    public function search(SearchCriteria $criteria): PaginatedResult;
    public function searchNearby(float $lat, float $lon, int $radiusKm, SearchCriteria $criteria): PaginatedResult;
}

