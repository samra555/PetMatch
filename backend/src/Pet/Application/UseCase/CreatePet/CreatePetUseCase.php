<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\CreatePet;

use App\Pet\Domain\Entity\Pet;
use App\Pet\Domain\Event\PetCreatedEvent;
use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Pet\Domain\ValueObject\Breed;
use App\Pet\Domain\ValueObject\Gender;
use App\Pet\Domain\ValueObject\Species;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\ValueObject\Uuid;

final class CreatePetUseCase
{
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(CreatePetRequest $request): CreatePetResponse
    {
        $pet = Pet::create(
            id:          Uuid::generate(),
            ownerId:     $request->ownerId,
            name:        $request->name,
            species:     Species::from($request->species),
            breed:       new Breed($request->breed),
            gender:      Gender::from($request->gender),
            ageMonths:   $request->ageMonths,
            description: $request->description,
        );

        $this->petRepository->save($pet);
        $this->eventBus->publish(new PetCreatedEvent($pet->getId(), $pet->getOwnerId()));

        return new CreatePetResponse($pet);
    }
}

