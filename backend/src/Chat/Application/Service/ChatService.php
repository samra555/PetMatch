<?php

declare(strict_types=1);

namespace App\Chat\Application\Service;

use App\Chat\Domain\Repository\ConversationRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;

final class ChatService
{
    public function __construct(private readonly ConversationRepositoryInterface $conversationRepository) {}

    public function getConversationsForPet(Uuid $petId): array
    {
        return $this->conversationRepository->findByPetId($petId);
    }
}

