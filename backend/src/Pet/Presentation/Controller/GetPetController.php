<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\GetPet\GetPetRequest;
use App\Pet\Application\UseCase\GetPet\GetPetUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/pets/{id}', methods: ['GET'])]
final class GetPetController
{
    public function __construct(private readonly GetPetUseCase $useCase) {}

    public function __invoke(string $id): JsonResponse
    {
        $response = ($this->useCase)(new GetPetRequest(Uuid::fromString($id)));
        return ApiResponse::success($response->toArray());
    }
}

