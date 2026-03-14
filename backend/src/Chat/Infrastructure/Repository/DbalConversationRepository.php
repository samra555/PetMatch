<?php

declare(strict_types=1);

namespace App\Chat\Infrastructure\Repository;

use App\Chat\Domain\Entity\Conversation;
use App\Chat\Domain\Repository\ConversationRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalConversationRepository implements ConversationRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findById(Uuid $id): ?Conversation
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM conversations WHERE id = :id', ['id' => (string)$id]);
        return $row ? $this->hydrate($row) : null;
    }

    public function findByPetId(Uuid $petId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM conversations WHERE pet_id_1 = :id OR pet_id_2 = :id ORDER BY created_at DESC',
            ['id' => (string)$petId]
        );
        return array_map($this->hydrate(...), $rows);
    }

    public function findByMatchId(Uuid $matchId): ?Conversation
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM conversations WHERE match_id = :id', ['id' => (string)$matchId]);
        return $row ? $this->hydrate($row) : null;
    }

    public function save(Conversation $conversation): void
    {
        $this->connection->insert('conversations', [
            'id'         => (string)$conversation->getId(),
            'match_id'   => (string)$conversation->getMatchId(),
            'pet_id_1'   => (string)$conversation->getPetId1(),
            'pet_id_2'   => (string)$conversation->getPetId2(),
            'created_at' => $conversation->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    private function hydrate(array $row): Conversation
    {
        return Conversation::create(
            Uuid::fromString($row['match_id']),
            Uuid::fromString($row['pet_id_1']),
            Uuid::fromString($row['pet_id_2'])
        );
    }
}

