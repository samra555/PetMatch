<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\DeletePet\DeletePetRequest;
use App\Pet\Application\UseCase\DeletePet\DeletePetUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/pets/{id}', methods: ['DELETE'])]
final class DeletePetController
{
    public function __construct(private readonly DeletePetUseCase $useCase) {}

    public function __invoke(string $id, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        ($this->useCase)(new DeletePetRequest(
            petId:       Uuid::fromString($id),
            requesterId: $user->getId(),
        ));
        return ApiResponse::success(null, 204);
    }
}

