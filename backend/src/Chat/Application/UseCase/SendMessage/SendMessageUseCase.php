<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\SendMessage;

use App\Chat\Domain\Entity\Message;
use App\Chat\Domain\Event\MessageSentEvent;
use App\Chat\Domain\Repository\MessageRepositoryInterface;
use App\Chat\Infrastructure\Mercure\MercureMessagePublisher;
use App\Shared\Application\Bus\EventBusInterface;

final class SendMessageUseCase
{
    public function __construct(
        private readonly MessageRepositoryInterface $messageRepository,
        private readonly MercureMessagePublisher $publisher,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(SendMessageRequest $request): SendMessageResponse
    {
        $message = Message::create($request->conversationId, $request->senderId, $request->content);
        $this->messageRepository->save($message);
        $this->publisher->publish($message);
        $this->eventBus->publish(new MessageSentEvent($message->getId(), $message->getConversationId(), $message->getSenderId()));
        return new SendMessageResponse($message);
    }
}

