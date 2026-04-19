<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\UploadPhoto\UploadPhotoRequest;
use App\Pet\Application\UseCase\UploadPhoto\UploadPhotoUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/pets/{id}/photos', methods: ['POST'])]
final class UploadPhotoController
{
    public function __construct(private readonly UploadPhotoUseCase $useCase) {}

    public function __invoke(string $id, Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)(new UploadPhotoRequest(
            petId:       Uuid::fromString($id),
            requesterId: $user->getId(),
            file:        $request->files->get('photo'),
        ));
        return ApiResponse::success($response->toArray(), 201);
    }
}

