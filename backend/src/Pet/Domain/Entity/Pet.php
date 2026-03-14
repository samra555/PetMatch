<?php

declare(strict_types=1);

namespace App\Pet\Domain\Entity;

use App\Pet\Domain\ValueObject\Breed;
use App\Pet\Domain\ValueObject\Gender;
use App\Pet\Domain\ValueObject\Species;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Pet
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $ownerId,
        private string $name,
        private Species $species,
        private Breed $breed,
        private Gender $gender,
        private int $ageMonths,
        private ?string $description,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {}

    public static function create(
        Uuid $id, Uuid $ownerId, string $name,
        Species $species, Breed $breed, Gender $gender,
        int $ageMonths, ?string $description = null,
    ): self {
        return new self($id, $ownerId, $name, $species, $breed, $gender, $ageMonths, $description,
            new DateTimeImmutable(), new DateTimeImmutable());
    }

    public function update(string $name, Breed $breed, int $ageMonths, ?string $description): void
    {
        $this->name        = $name;
        $this->breed       = $breed;
        $this->ageMonths   = $ageMonths;
        $this->description = $description;
        $this->updatedAt   = new DateTimeImmutable();
    }

    public function getId(): Uuid { return $this->id; }
    public function getOwnerId(): Uuid { return $this->ownerId; }
    public function getName(): string { return $this->name; }
    public function getSpecies(): Species { return $this->species; }
    public function getBreed(): Breed { return $this->breed; }
    public function getGender(): Gender { return $this->gender; }
    public function getAgeMonths(): int { return $this->ageMonths; }
    public function getDescription(): ?string { return $this->description; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

