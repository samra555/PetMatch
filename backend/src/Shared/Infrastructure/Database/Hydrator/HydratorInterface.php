<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Database\Hydrator;

interface HydratorInterface
{
    public function hydrate(array $data, string $class): object;
}

