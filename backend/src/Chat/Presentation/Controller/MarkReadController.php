<?php

declare(strict_types=1);

namespace App\Chat\Presentation\Controller;

use App\Chat\Application\UseCase\MarkRead\MarkReadRequest;
use App\Chat\Application\UseCase\MarkRead\MarkReadUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/conversations/{id}/read', methods: ['POST'])]
final class MarkReadController
{
    public function __construct(private readonly MarkReadUseCase $useCase) {}

    public function __invoke(string $id, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        ($this->useCase)(new MarkReadRequest(Uuid::fromString($id), $user->getId()));
        return ApiResponse::success(null);
    }
}

