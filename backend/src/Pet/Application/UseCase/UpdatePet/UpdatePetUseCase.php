<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UpdatePet;

use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Pet\Domain\ValueObject\Breed;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\Exception\AccessDeniedException;
use App\Shared\Domain\Exception\NotFoundException;
use App\Pet\Domain\Event\PetUpdatedEvent;

final class UpdatePetUseCase
{
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(UpdatePetRequest $request): UpdatePetResponse
    {
        $pet = $this->petRepository->findById($request->petId);
        if ($pet === null) {
            throw new NotFoundException('Pet', (string) $request->petId);
        }
        if (!$pet->getOwnerId()->equals($request->requesterId)) {
            throw new AccessDeniedException();
        }

        $pet->update($request->name, new Breed($request->breed), $request->ageMonths, $request->description);
        $this->petRepository->update($pet);
        $this->eventBus->publish(new PetUpdatedEvent($pet->getId()));

        return new UpdatePetResponse($pet);
    }
}

