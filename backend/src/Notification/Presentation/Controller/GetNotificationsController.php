<?php

declare(strict_types=1);

namespace App\Notification\Presentation\Controller;

use App\Notification\Application\UseCase\GetNotifications\GetNotificationsRequest;
use App\Notification\Application\UseCase\GetNotifications\GetNotificationsUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api/v1/notifications', methods: ['GET'])]
final class GetNotificationsController
{
    public function __construct(private readonly GetNotificationsUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] $user): JsonResponse
    {
        $response = ($this->useCase)(new GetNotificationsRequest(
            userId:  $user->getId(),
            page:    (int)$request->query->get('page', 1),
        ));
        return ApiResponse::success($response->toArray());
    }
}

