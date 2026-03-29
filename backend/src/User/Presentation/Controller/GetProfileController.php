<?php

declare(strict_types=1);

namespace App\User\Presentation\Controller;

use App\User\Application\UseCase\GetProfile\GetProfileUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/users/me', methods: ['GET'])]
final class GetProfileController
{
    public function __construct(private readonly GetProfileUseCase $useCase) {}

    public function __invoke(#[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)($user->getId());
        return ApiResponse::success($response->toArray());
    }
}

