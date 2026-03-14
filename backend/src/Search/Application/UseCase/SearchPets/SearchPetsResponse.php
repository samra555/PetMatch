<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchPets;

use App\Shared\Application\DTO\PaginatedResult;

final class SearchPetsResponse
{
    public function __construct(private readonly PaginatedResult $result) {}

    public function toArray(): array { return $this->result->toArray(); }
}

