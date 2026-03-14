<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchPets;

use App\Search\Domain\Repository\SearchRepositoryInterface;

final class SearchPetsUseCase
{
    public function __construct(private readonly SearchRepositoryInterface $searchRepository) {}

    public function __invoke(SearchPetsRequest $request): SearchPetsResponse
    {
        $result = $this->searchRepository->search($request->criteria);
        return new SearchPetsResponse($result);
    }
}

