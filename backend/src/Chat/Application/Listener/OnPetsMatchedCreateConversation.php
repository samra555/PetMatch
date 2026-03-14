<?php

declare(strict_types=1);

namespace App\Chat\Application\Listener;

use App\Chat\Domain\Entity\Conversation;
use App\Chat\Domain\Repository\ConversationRepositoryInterface;
use App\Matching\Domain\Event\PetsMatchedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class OnPetsMatchedCreateConversation
{
    public function __construct(private readonly ConversationRepositoryInterface $conversationRepository) {}

    public function __invoke(PetsMatchedEvent $event): void
    {
        $conversation = Conversation::create($event->matchId, $event->petId1, $event->petId2);
        $this->conversationRepository->save($conversation);
    }
}

