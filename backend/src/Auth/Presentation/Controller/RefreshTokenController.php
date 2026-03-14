<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\RefreshToken\RefreshTokenRequest;
use App\Auth\Application\UseCase\RefreshToken\RefreshTokenUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/refresh', methods: ['POST'])]
final class RefreshTokenController
{
    public function __construct(private readonly RefreshTokenUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $response = ($this->useCase)(new RefreshTokenRequest(
            refreshToken: $data['refresh_token'] ?? '',
        ));

        return ApiResponse::success($response->toArray());
    }
}

