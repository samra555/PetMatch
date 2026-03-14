<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\ListPets;

final class ListPetsResponse
{
    public function __construct(private readonly array $pets) {}

    public function toArray(): array
    {
        return array_map(fn($pet) => [
            'id'        => (string) $pet->getId(),
            'name'      => $pet->getName(),
            'species'   => $pet->getSpecies()->value,
            'breed'     => (string) $pet->getBreed(),
            'gender'    => $pet->getGender()->value,
            'age_months'=> $pet->getAgeMonths(),
        ], $this->pets);
    }
}

