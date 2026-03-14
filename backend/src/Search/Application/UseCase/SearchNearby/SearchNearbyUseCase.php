<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchNearby;

use App\Search\Domain\Repository\SearchRepositoryInterface;
use App\Search\Domain\ValueObject\SearchCriteria;

final class SearchNearbyUseCase
{
    public function __construct(private readonly SearchRepositoryInterface $searchRepository) {}

    public function __invoke(SearchNearbyRequest $request): SearchNearbyResponse
    {
        $criteria = new SearchCriteria(species: $request->species, page: $request->page, perPage: $request->perPage);
        $result = $this->searchRepository->searchNearby($request->latitude, $request->longitude, $request->radiusKm, $criteria);
        return new SearchNearbyResponse($result);
    }
}

