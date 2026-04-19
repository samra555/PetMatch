<?php

declare(strict_types=1);

namespace App\Notification\Presentation\Controller;

use App\Notification\Application\UseCase\MarkRead\MarkNotificationReadRequest;
use App\Notification\Application\UseCase\MarkRead\MarkNotificationReadUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/notifications/{id}/read', methods: ['POST'])]
final class MarkNotificationReadController
{
    public function __construct(private readonly MarkNotificationReadUseCase $useCase) {}

    public function __invoke(string $id, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        ($this->useCase)(new MarkNotificationReadRequest(Uuid::fromString($id), $user->getId()));
        return ApiResponse::success(null);
    }
}

