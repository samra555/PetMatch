<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchPets;

use App\Search\Domain\ValueObject\SearchCriteria;

final class SearchPetsRequest
{
    public function __construct(
        public readonly SearchCriteria $criteria,
    ) {}
}

