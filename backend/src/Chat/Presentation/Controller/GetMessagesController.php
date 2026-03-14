<?php

declare(strict_types=1);

namespace App\Chat\Presentation\Controller;

use App\Chat\Application\UseCase\GetMessages\GetMessagesRequest;
use App\Chat\Application\UseCase\GetMessages\GetMessagesUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/conversations/{id}/messages', methods: ['GET'])]
final class GetMessagesController
{
    public function __construct(private readonly GetMessagesUseCase $useCase) {}

    public function __invoke(string $id, Request $request): JsonResponse
    {
        $response = ($this->useCase)(new GetMessagesRequest(
            conversationId: Uuid::fromString($id),
            page:           (int)$request->query->get('page', 1),
        ));
        return ApiResponse::success($response->toArray());
    }
}

