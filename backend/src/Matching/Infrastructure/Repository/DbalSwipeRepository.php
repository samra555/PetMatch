<?php

declare(strict_types=1);

namespace App\Matching\Infrastructure\Repository;

use App\Matching\Domain\Entity\Swipe;
use App\Matching\Domain\Repository\SwipeRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalSwipeRepository implements SwipeRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findBySwiperId(Uuid $swiperId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM swipes WHERE swiper_id = :id', ['id' => (string)$swiperId]
        );
        return array_map(fn($r) => Swipe::create(
            Uuid::fromString($r['swiper_id']), Uuid::fromString($r['target_pet_id']), (bool)$r['liked']
        ), $rows);
    }

    public function findMutualLike(Uuid $petA, Uuid $petB): bool
    {
        $count = $this->connection->fetchOne(
            'SELECT COUNT(*) FROM swipes WHERE swiper_id = :b AND target_pet_id = :a AND liked = true',
            ['a' => (string)$petA, 'b' => (string)$petB]
        );
        return (int)$count > 0;
    }

    public function save(Swipe $swipe): void
    {
        $this->connection->insert('swipes', [
            'id'            => (string)$swipe->getId(),
            'swiper_id'     => (string)$swipe->getSwiperId(),
            'target_pet_id' => (string)$swipe->getTargetPetId(),
            'liked'         => $swipe->isLiked() ? 1 : 0,
            'swiped_at'     => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
    }
}

