<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\CreatePet;

use App\Pet\Domain\Entity\Pet;

final class CreatePetResponse
{
    public function __construct(private readonly Pet $pet) {}

    public function toArray(): array
    {
        return [
            'id'          => (string) $this->pet->getId(),
            'name'        => $this->pet->getName(),
            'species'     => $this->pet->getSpecies()->value,
            'breed'       => (string) $this->pet->getBreed(),
            'gender'      => $this->pet->getGender()->value,
            'age_months'  => $this->pet->getAgeMonths(),
            'description' => $this->pet->getDescription(),
            'created_at'  => $this->pet->getCreatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}

