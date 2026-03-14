<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\MarkRead;

use App\Shared\Domain\ValueObject\Uuid;

final class MarkReadRequest
{
    public function __construct(
        public readonly Uuid $conversationId,
        public readonly Uuid $readerId,
    ) {}
}

