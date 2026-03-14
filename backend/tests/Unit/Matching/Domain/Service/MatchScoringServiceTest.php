<?php

declare(strict_types=1);

namespace App\Tests\Unit\Matching\Domain\Service;

use App\Matching\Domain\Service\MatchScoringService;
use App\Pet\Domain\Entity\Pet;
use App\Pet\Domain\ValueObject\Breed;
use App\Pet\Domain\ValueObject\Gender;
use App\Pet\Domain\ValueObject\Species;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class MatchScoringServiceTest extends TestCase
{
    private MatchScoringService $service;

    protected function setUp(): void
    {
        $this->service = new MatchScoringService();
    }

    public function testSameSpeciesGivesHigherScore(): void
    {
        $petA = Pet::create(Uuid::generate(), Uuid::generate(), 'A', Species::Dog, new Breed('Lab'), Gender::Male, 12);
        $petB = Pet::create(Uuid::generate(), Uuid::generate(), 'B', Species::Dog, new Breed('Lab'), Gender::Female, 12);
        $petC = Pet::create(Uuid::generate(), Uuid::generate(), 'C', Species::Cat, new Breed('Siamese'), Gender::Female, 12);

        $this->assertGreaterThan($this->service->score($petA, $petC), $this->service->score($petA, $petB));
    }
}

