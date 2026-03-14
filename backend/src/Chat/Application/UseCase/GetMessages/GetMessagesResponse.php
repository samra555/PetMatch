<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\GetMessages;

final class GetMessagesResponse
{
    public function __construct(private readonly array $messages) {}

    public function toArray(): array
    {
        return array_map(fn($m) => [
            'id'      => (string)$m->getId(),
            'sender'  => (string)$m->getSenderId(),
            'content' => $m->getContent(),
            'is_read' => $m->isRead(),
            'sent_at' => $m->getSentAt()->format(\DateTimeInterface::ATOM),
        ], $this->messages);
    }
}

