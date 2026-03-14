<?php

declare(strict_types=1);

namespace App\User\Presentation\Controller;

use App\User\Application\UseCase\UpdateProfile\UpdateProfileRequest;
use App\User\Application\UseCase\UpdateProfile\UpdateProfileUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api/v1/users/me', methods: ['PUT'])]
final class UpdateProfileController
{
    public function __construct(private readonly UpdateProfileUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $response = ($this->useCase)(new UpdateProfileRequest(
            userId:   $user->getId(),
            name:     $data['name'] ?? null,
            latitude: $data['latitude'] ?? null,
            longitude: $data['longitude'] ?? null,
        ));

        return ApiResponse::success($response->toArray());
    }
}

