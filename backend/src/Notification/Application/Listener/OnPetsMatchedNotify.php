<?php

declare(strict_types=1);

namespace App\Notification\Application\Listener;

use App\Matching\Domain\Event\PetsMatchedEvent;
use App\Notification\Application\Service\NotificationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class OnPetsMatchedNotify
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function __invoke(PetsMatchedEvent $event): void
    {
        $this->notificationService->notify(
            userId:  $event->petId1,
            type:    'match',
            message: 'Your pet has a new match! 🐾',
            payload: ['match_id' => (string)$event->matchId],
        );
    }
}

