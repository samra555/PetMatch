<?php

declare(strict_types=1);

namespace App\Pet\Application\Service;

use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;
use App\Shared\Domain\ValueObject\Uuid;

final class PetService
{
    public function __construct(private readonly PetRepositoryInterface $petRepository) {}

    public function getOrFail(Uuid $id): \App\Pet\Domain\Entity\Pet
    {
        $pet = $this->petRepository->findById($id);
        if ($pet === null) {
            throw new NotFoundException('Pet', (string) $id);
        }
        return $pet;
    }
}

