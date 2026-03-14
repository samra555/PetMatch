<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\GetMessages;

use App\Shared\Domain\ValueObject\Uuid;

final class GetMessagesRequest
{
    public function __construct(
        public readonly Uuid $conversationId,
        public readonly int $page = 1,
        public readonly int $perPage = 50,
    ) {}
}

