<?php

declare(strict_types=1);

namespace App\Pet\Domain\ValueObject;

final class Breed
{
    public function __construct(public readonly string $value) {}

    public function __toString(): string { return $this->value; }
}

