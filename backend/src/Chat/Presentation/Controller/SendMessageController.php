<?php

declare(strict_types=1);

namespace App\Chat\Presentation\Controller;

use App\Chat\Application\UseCase\SendMessage\SendMessageRequest;
use App\Chat\Application\UseCase\SendMessage\SendMessageUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/conversations/{id}/messages', methods: ['POST'])]
final class SendMessageController
{
    public function __construct(private readonly SendMessageUseCase $useCase) {}

    public function __invoke(string $id, Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $response = ($this->useCase)(new SendMessageRequest(
            conversationId: Uuid::fromString($id),
            senderId:       $user->getId(),
            content:        $data['content'] ?? '',
        ));
        return ApiResponse::success($response->toArray(), 201);
    }
}

