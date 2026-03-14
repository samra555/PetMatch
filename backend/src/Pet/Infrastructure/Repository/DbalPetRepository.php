<?php

declare(strict_types=1);

namespace App\Pet\Infrastructure\Repository;

use App\Pet\Domain\Entity\Pet;
use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Pet\Domain\ValueObject\Breed;
use App\Pet\Domain\ValueObject\Gender;
use App\Pet\Domain\ValueObject\Species;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalPetRepository implements PetRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findById(Uuid $id): ?Pet
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM pets WHERE id = :id',
            ['id' => (string) $id]
        );
        return $row ? $this->hydrate($row) : null;
    }

    public function findByOwnerId(Uuid $ownerId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM pets WHERE owner_id = :owner_id ORDER BY created_at DESC',
            ['owner_id' => (string) $ownerId]
        );
        return array_map($this->hydrate(...), $rows);
    }

    public function save(Pet $pet): void
    {
        $this->connection->insert('pets', [
            'id'          => (string) $pet->getId(),
            'owner_id'    => (string) $pet->getOwnerId(),
            'name'        => $pet->getName(),
            'species'     => $pet->getSpecies()->value,
            'breed'       => (string) $pet->getBreed(),
            'gender'      => $pet->getGender()->value,
            'age_months'  => $pet->getAgeMonths(),
            'description' => $pet->getDescription(),
            'created_at'  => $pet->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Pet $pet): void
    {
        $this->connection->update('pets', [
            'name'        => $pet->getName(),
            'breed'       => (string) $pet->getBreed(),
            'age_months'  => $pet->getAgeMonths(),
            'description' => $pet->getDescription(),
            'updated_at'  => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ], ['id' => (string) $pet->getId()]);
    }

    public function delete(Uuid $id): void
    {
        $this->connection->delete('pets', ['id' => (string) $id]);
    }

    private function hydrate(array $row): Pet
    {
        return Pet::create(
            id:          Uuid::fromString($row['id']),
            ownerId:     Uuid::fromString($row['owner_id']),
            name:        $row['name'],
            species:     Species::from($row['species']),
            breed:       new Breed($row['breed']),
            gender:      Gender::from($row['gender']),
            ageMonths:   (int) $row['age_months'],
            description: $row['description'] ?? null,
        );
    }
}

