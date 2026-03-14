<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\GetPet;

use App\Shared\Domain\ValueObject\Uuid;

final class GetPetRequest
{
    public function __construct(public readonly Uuid $petId) {}
}

