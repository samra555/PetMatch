<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\ListMatches;

use App\Shared\Domain\ValueObject\Uuid;

final class ListMatchesRequest
{
    public function __construct(public readonly Uuid $petId) {}
}

