<?php

declare(strict_types=1);

namespace App\Matching\Presentation\Controller;

use App\Matching\Application\UseCase\Unmatch\UnmatchRequest;
use App\Matching\Application\UseCase\Unmatch\UnmatchUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/matches/{id}', methods: ['DELETE'])]
final class UnmatchController
{
    public function __construct(private readonly UnmatchUseCase $useCase) {}

    public function __invoke(string $id, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        ($this->useCase)(new UnmatchRequest(Uuid::fromString($id), $user->getId()));
        return ApiResponse::success(null, 204);
    }
}

