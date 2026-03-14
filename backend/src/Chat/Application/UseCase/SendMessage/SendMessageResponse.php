<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\SendMessage;

use App\Chat\Domain\Entity\Message;

final class SendMessageResponse
{
    public function __construct(private readonly Message $message) {}

    public function toArray(): array
    {
        return [
            'id'      => (string)$this->message->getId(),
            'content' => $this->message->getContent(),
            'sent_at' => $this->message->getSentAt()->format(\DateTimeInterface::ATOM),
        ];
    }
}

