<?php

declare(strict_types=1);

namespace App\Tests\Unit\Pet\Domain\Entity;

use App\Pet\Domain\Entity\Pet;
use App\Pet\Domain\ValueObject\Breed;
use App\Pet\Domain\ValueObject\Gender;
use App\Pet\Domain\ValueObject\Species;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class PetTest extends TestCase
{
    public function testCreatePet(): void
    {
        $pet = Pet::create(
            id: Uuid::generate(),
            ownerId: Uuid::generate(),
            name: 'Rex',
            species: Species::Dog,
            breed: new Breed('Labrador'),
            gender: Gender::Male,
            ageMonths: 24,
        );

        $this->assertSame('Rex', $pet->getName());
        $this->assertSame(Species::Dog, $pet->getSpecies());
        $this->assertSame(24, $pet->getAgeMonths());
    }

    public function testUpdatePet(): void
    {
        $pet = Pet::create(Uuid::generate(), Uuid::generate(), 'Rex', Species::Dog, new Breed('Lab'), Gender::Male, 12);
        $pet->update('Buddy', new Breed('Golden'), 18, 'Friendly dog');
        $this->assertSame('Buddy', $pet->getName());
        $this->assertSame(18, $pet->getAgeMonths());
    }
}

