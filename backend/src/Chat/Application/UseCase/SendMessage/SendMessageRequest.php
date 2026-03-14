<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\SendMessage;

use App\Shared\Domain\ValueObject\Uuid;

final class SendMessageRequest
{
    public function __construct(
        public readonly Uuid $conversationId,
        public readonly Uuid $senderId,
        public readonly string $content,
    ) {}
}

