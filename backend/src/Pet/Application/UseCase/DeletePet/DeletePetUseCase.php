<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\DeletePet;

use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Shared\Domain\Exception\AccessDeniedException;
use App\Shared\Domain\Exception\NotFoundException;

final class DeletePetUseCase
{
    public function __construct(private readonly PetRepositoryInterface $petRepository) {}

    public function __invoke(DeletePetRequest $request): void
    {
        $pet = $this->petRepository->findById($request->petId);
        if ($pet === null) {
            throw new NotFoundException('Pet', (string) $request->petId);
        }
        if (!$pet->getOwnerId()->equals($request->requesterId)) {
            throw new AccessDeniedException();
        }
        $this->petRepository->delete($request->petId);
    }
}

