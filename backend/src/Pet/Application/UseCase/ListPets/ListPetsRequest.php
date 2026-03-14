<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\ListPets;

use App\Shared\Domain\ValueObject\Uuid;

final class ListPetsRequest
{
    public function __construct(
        public readonly Uuid $ownerId,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}

