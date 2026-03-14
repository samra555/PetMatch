<?php

declare(strict_types=1);

namespace App\Search\Application\UseCase\SearchNearby;

use App\Shared\Application\DTO\PaginatedResult;

final class SearchNearbyResponse
{
    public function __construct(private readonly PaginatedResult $result) {}

    public function toArray(): array { return $this->result->toArray(); }
}

