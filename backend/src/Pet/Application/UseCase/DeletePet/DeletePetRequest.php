<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\DeletePet;

use App\Shared\Domain\ValueObject\Uuid;

final class DeletePetRequest
{
    public function __construct(
        public readonly Uuid $petId,
        public readonly Uuid $requesterId,
    ) {}
}

