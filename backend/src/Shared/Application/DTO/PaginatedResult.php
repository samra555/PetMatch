<?php

declare(strict_types=1);

namespace App\Shared\Application\DTO;

final class PaginatedResult
{
    public function __construct(
        public readonly array $items,
        public readonly int $total,
        public readonly int $page,
        public readonly int $perPage,
    ) {}

    public function toArray(): array
    {
        return [
            'items' => $this->items,
            'total' => $this->total,
            'page' => $this->page,
            'per_page' => $this->perPage,
            'pages' => (int) ceil($this->total / $this->perPage),
        ];
    }
}

