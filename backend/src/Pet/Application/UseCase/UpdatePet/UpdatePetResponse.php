<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UpdatePet;

use App\Pet\Domain\Entity\Pet;

final class UpdatePetResponse
{
    public function __construct(private readonly Pet $pet) {}

    public function toArray(): array
    {
        return ['id' => (string) $this->pet->getId(), 'name' => $this->pet->getName()];
    }
}

