<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Swipe;

final class SwipeResponse
{
    public function __construct(public readonly bool $isMatch) {}

    public function toArray(): array { return ['is_match' => $this->isMatch]; }
}

