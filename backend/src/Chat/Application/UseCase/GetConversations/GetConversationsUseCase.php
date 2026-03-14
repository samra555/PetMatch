<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\GetConversations;

use App\Chat\Domain\Repository\ConversationRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;

final class GetConversationsUseCase
{
    public function __construct(private readonly ConversationRepositoryInterface $conversationRepository) {}

    public function __invoke(Uuid $petId): GetConversationsResponse
    {
        $conversations = $this->conversationRepository->findByPetId($petId);
        return new GetConversationsResponse($conversations);
    }
}

