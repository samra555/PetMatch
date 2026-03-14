<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Discover;

final class DiscoverResponse
{
    public function __construct(private readonly array $pets) {}

    public function toArray(): array { return ['pets' => $this->pets]; }
}

