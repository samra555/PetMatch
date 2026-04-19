<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\CreatePet\CreatePetRequest;
use App\Pet\Application\UseCase\CreatePet\CreatePetUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/pets', methods: ['POST'])]
final class CreatePetController
{
    public function __construct(private readonly CreatePetUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $response = ($this->useCase)(new CreatePetRequest(
            ownerId:     $user->getId(),
            name:        $data['name'] ?? '',
            species:     $data['species'] ?? '',
            breed:       $data['breed'] ?? '',
            gender:      $data['gender'] ?? '',
            ageMonths:   (int) ($data['age_months'] ?? 0),
            description: $data['description'] ?? null,
        ));
        return ApiResponse::success($response->toArray(), 201);
    }
}

