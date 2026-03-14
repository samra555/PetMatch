<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\MarkRead;

use App\Chat\Domain\Repository\MessageRepositoryInterface;

final class MarkReadUseCase
{
    public function __construct(private readonly MessageRepositoryInterface $messageRepository) {}

    public function __invoke(MarkReadRequest $request): void
    {
        $this->messageRepository->markAllRead($request->conversationId, $request->readerId);
    }
}

