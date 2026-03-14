<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\ListPets;

use App\Pet\Domain\Repository\PetRepositoryInterface;

final class ListPetsUseCase
{
    public function __construct(private readonly PetRepositoryInterface $petRepository) {}

    public function __invoke(ListPetsRequest $request): ListPetsResponse
    {
        $pets = $this->petRepository->findByOwnerId($request->ownerId);
        return new ListPetsResponse($pets);
    }
}

