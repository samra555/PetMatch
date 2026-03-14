<?php

declare(strict_types=1);

namespace App\Shared\Application\DTO;

final class PaginationRequest
{
    public function __construct(
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }
}

