<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\ListMatches;

use App\Matching\Domain\Repository\MatchRepositoryInterface;

final class ListMatchesUseCase
{
    public function __construct(private readonly MatchRepositoryInterface $matchRepository) {}

    public function __invoke(ListMatchesRequest $request): ListMatchesResponse
    {
        $matches = $this->matchRepository->findByPetId($request->petId);
        return new ListMatchesResponse($matches);
    }
}

