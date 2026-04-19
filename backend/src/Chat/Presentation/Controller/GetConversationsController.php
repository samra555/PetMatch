<?php

declare(strict_types=1);

namespace App\Chat\Presentation\Controller;

use App\Chat\Application\UseCase\GetConversations\GetConversationsUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/conversations', methods: ['GET'])]
final class GetConversationsController
{
    public function __construct(private readonly GetConversationsUseCase $useCase) {}

    public function __invoke(#[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)($user->getId());
        return ApiResponse::success($response->toArray());
    }
}

