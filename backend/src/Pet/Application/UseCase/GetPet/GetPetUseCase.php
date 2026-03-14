<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\GetPet;

use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class GetPetUseCase
{
    public function __construct(private readonly PetRepositoryInterface $petRepository) {}

    public function __invoke(GetPetRequest $request): GetPetResponse
    {
        $pet = $this->petRepository->findById($request->petId);
        if ($pet === null) {
            throw new NotFoundException('Pet', (string) $request->petId);
        }
        return new GetPetResponse($pet);
    }
}

