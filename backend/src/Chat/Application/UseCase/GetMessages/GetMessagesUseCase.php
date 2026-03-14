<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\GetMessages;

use App\Chat\Domain\Repository\MessageRepositoryInterface;

final class GetMessagesUseCase
{
    public function __construct(private readonly MessageRepositoryInterface $messageRepository) {}

    public function __invoke(GetMessagesRequest $request): GetMessagesResponse
    {
        $messages = $this->messageRepository->findByConversationId($request->conversationId, $request->page, $request->perPage);
        return new GetMessagesResponse($messages);
    }
}

