<?php

declare(strict_types=1);

namespace App\Matching\Domain\Service;

use App\Pet\Domain\Entity\Pet;

final class MatchScoringService
{
    public function score(Pet $petA, Pet $petB): float
    {
        $score = 0.0;

        if ($petA->getSpecies() === $petB->getSpecies()) {
            $score += 40.0;
        }

        $ageDiff = abs($petA->getAgeMonths() - $petB->getAgeMonths());
        $score += max(0, 30 - $ageDiff);

        if ((string) $petA->getBreed() === (string) $petB->getBreed()) {
            $score += 30.0;
        }

        return $score;
    }
}

