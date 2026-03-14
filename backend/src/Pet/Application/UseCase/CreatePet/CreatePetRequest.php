<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\CreatePet;

use App\Shared\Domain\ValueObject\Uuid;

final class CreatePetRequest
{
    public function __construct(
        public readonly Uuid $ownerId,
        public readonly string $name,
        public readonly string $species,
        public readonly string $breed,
        public readonly string $gender,
        public readonly int $ageMonths,
        public readonly ?string $description = null,
    ) {}
}

