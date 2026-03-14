<?php

declare(strict_types=1);

namespace App\Matching\Application\Service;

use App\Matching\Domain\Repository\MatchRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;

final class MatchService
{
    public function __construct(private readonly MatchRepositoryInterface $matchRepository) {}

    public function getMatchesForPet(Uuid $petId): array
    {
        return $this->matchRepository->findByPetId($petId);
    }
}

