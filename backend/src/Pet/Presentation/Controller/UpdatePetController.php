<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\UpdatePet\UpdatePetRequest;
use App\Pet\Application\UseCase\UpdatePet\UpdatePetUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/pets/{id}', methods: ['PUT'])]
final class UpdatePetController
{
    public function __construct(private readonly UpdatePetUseCase $useCase) {}

    public function __invoke(string $id, Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $response = ($this->useCase)(new UpdatePetRequest(
            petId:       Uuid::fromString($id),
            requesterId: $user->getId(),
            name:        $data['name'] ?? '',
            breed:       $data['breed'] ?? '',
            ageMonths:   (int) ($data['age_months'] ?? 0),
            description: $data['description'] ?? null,
        ));
        return ApiResponse::success($response->toArray());
    }
}

