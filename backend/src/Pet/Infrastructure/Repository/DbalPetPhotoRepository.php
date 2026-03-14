<?php

declare(strict_types=1);

namespace App\Pet\Infrastructure\Repository;

use App\Pet\Domain\Entity\PetPhoto;
use App\Pet\Domain\Repository\PetPhotoRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalPetPhotoRepository implements PetPhotoRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findByPetId(Uuid $petId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM pet_photos WHERE pet_id = :pet_id ORDER BY sort_order ASC',
            ['pet_id' => (string) $petId]
        );
        return array_map(fn($row) => PetPhoto::create(
            Uuid::fromString($row['pet_id']), $row['url'], (int) $row['sort_order']
        ), $rows);
    }

    public function save(PetPhoto $photo): void
    {
        $this->connection->insert('pet_photos', [
            'id'         => (string) $photo->getId(),
            'pet_id'     => (string) $photo->getPetId(),
            'url'        => $photo->getUrl(),
            'sort_order' => $photo->getSortOrder(),
            'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
    }

    public function delete(Uuid $id): void
    {
        $this->connection->delete('pet_photos', ['id' => (string) $id]);
    }
}

