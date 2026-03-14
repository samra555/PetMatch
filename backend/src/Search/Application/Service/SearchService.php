<?php

declare(strict_types=1);

namespace App\Search\Application\Service;

use App\Search\Domain\Repository\SearchRepositoryInterface;
use App\Search\Domain\ValueObject\SearchCriteria;
use App\Shared\Application\DTO\PaginatedResult;

final class SearchService
{
    public function __construct(private readonly SearchRepositoryInterface $searchRepository) {}

    public function search(SearchCriteria $criteria): PaginatedResult
    {
        return $this->searchRepository->search($criteria);
    }
}

