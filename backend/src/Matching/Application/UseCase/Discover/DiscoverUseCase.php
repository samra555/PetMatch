<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Discover;

use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Matching\Domain\Repository\SwipeRepositoryInterface;

final class DiscoverUseCase
{
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly SwipeRepositoryInterface $swipeRepository,
    ) {}

    public function __invoke(DiscoverRequest $request): DiscoverResponse
    {
        $alreadySwiped = array_map(
            fn($s) => (string)$s->getTargetPetId(),
            $this->swipeRepository->findBySwiperId($request->petId)
        );
        // TODO: query pets excluding already swiped, ordered by score
        $pets = [];
        return new DiscoverResponse($pets);
    }
}

