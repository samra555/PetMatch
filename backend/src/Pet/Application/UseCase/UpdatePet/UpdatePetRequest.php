<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UpdatePet;

use App\Shared\Domain\ValueObject\Uuid;

final class UpdatePetRequest
{
    public function __construct(
        public readonly Uuid $petId,
        public readonly Uuid $requesterId,
        public readonly string $name,
        public readonly string $breed,
        public readonly int $ageMonths,
        public readonly ?string $description,
    ) {}
}

