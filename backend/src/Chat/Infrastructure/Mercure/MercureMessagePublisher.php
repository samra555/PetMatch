<?php

declare(strict_types=1);

namespace App\Chat\Infrastructure\Mercure;

use App\Chat\Domain\Entity\Message;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

final class MercureMessagePublisher
{
    public function __construct(private readonly HubInterface $hub) {}

    public function publish(Message $message): void
    {
        $this->hub->publish(new Update(
            topics: [sprintf('/conversations/%s', $message->getConversationId())],
            data: json_encode([
                'id'      => (string)$message->getId(),
                'sender'  => (string)$message->getSenderId(),
                'content' => $message->getContent(),
                'sent_at' => $message->getSentAt()->format(\DateTimeInterface::ATOM),
            ])
        ));
    }
}

