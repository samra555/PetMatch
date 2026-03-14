<?php

declare(strict_types=1);

namespace App\Chat\Domain\Repository;

use App\Chat\Domain\Entity\Conversation;
use App\Shared\Domain\ValueObject\Uuid;

interface ConversationRepositoryInterface
{
    public function findById(Uuid $id): ?Conversation;
    public function findByPetId(Uuid $petId): array;
    public function findByMatchId(Uuid $matchId): ?Conversation;
    public function save(Conversation $conversation): void;
}

