<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Swipe;

use App\Matching\Domain\Entity\PetMatch;
use App\Matching\Domain\Entity\Swipe;
use App\Matching\Domain\Event\PetsMatchedEvent;
use App\Matching\Domain\Repository\MatchRepositoryInterface;
use App\Matching\Domain\Repository\SwipeRepositoryInterface;
use App\Shared\Application\Bus\EventBusInterface;

final class SwipeUseCase
{
    public function __construct(
        private readonly SwipeRepositoryInterface $swipeRepository,
        private readonly MatchRepositoryInterface $matchRepository,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(SwipeRequest $request): SwipeResponse
    {
        $swipe = Swipe::create($request->swiperId, $request->targetPetId, $request->liked);
        $this->swipeRepository->save($swipe);

        $isMatch = false;
        if ($request->liked) {
            $isMatch = $this->swipeRepository->findMutualLike($request->swiperId, $request->targetPetId);
            if ($isMatch) {
                $match = PetMatch::create($request->swiperId, $request->targetPetId);
                $this->matchRepository->save($match);
                $this->eventBus->publish(new PetsMatchedEvent($match->getId(), $match->getPetId1(), $match->getPetId2()));
            }
        }

        return new SwipeResponse(isMatch: $isMatch);
    }
}

