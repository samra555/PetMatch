<?php

declare(strict_types=1);

namespace App\Matching\Infrastructure\Repository;

use App\Matching\Domain\Entity\PetMatch;
use App\Matching\Domain\Repository\MatchRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalMatchRepository implements MatchRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findById(Uuid $id): ?PetMatch
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM matches WHERE id = :id', ['id' => (string)$id]);
        return $row ? PetMatch::create(Uuid::fromString($row['pet_id_1']), Uuid::fromString($row['pet_id_2'])) : null;
    }

    public function findByPetId(Uuid $petId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM matches WHERE pet_id_1 = :id OR pet_id_2 = :id ORDER BY matched_at DESC',
            ['id' => (string)$petId]
        );
        return array_map(fn($r) => PetMatch::create(Uuid::fromString($r['pet_id_1']), Uuid::fromString($r['pet_id_2'])), $rows);
    }

    public function save(PetMatch $match): void
    {
        $this->connection->insert('matches', [
            'id'         => (string)$match->getId(),
            'pet_id_1'   => (string)$match->getPetId1(),
            'pet_id_2'   => (string)$match->getPetId2(),
            'matched_at' => $match->getMatchedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function delete(Uuid $id): void
    {
        $this->connection->delete('matches', ['id' => (string)$id]);
    }
}
