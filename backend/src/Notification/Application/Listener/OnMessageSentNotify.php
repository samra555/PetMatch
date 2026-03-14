<?php

declare(strict_types=1);

namespace App\Notification\Application\Listener;

use App\Chat\Domain\Event\MessageSentEvent;
use App\Notification\Application\Service\NotificationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class OnMessageSentNotify
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function __invoke(MessageSentEvent $event): void
    {
        $this->notificationService->notify(
            userId:  $event->senderId,
            type:    'message',
            message: 'You have a new message! 💬',
            payload: ['conversation_id' => (string)$event->conversationId],
        );
    }
}

