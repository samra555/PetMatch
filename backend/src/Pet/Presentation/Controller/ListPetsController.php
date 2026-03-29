<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Controller;

use App\Pet\Application\UseCase\ListPets\ListPetsRequest;
use App\Pet\Application\UseCase\ListPets\ListPetsUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/pets', methods: ['GET'])]
final class ListPetsController
{
    public function __construct(private readonly ListPetsUseCase $useCase) {}

    public function __invoke(#[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)(new ListPetsRequest(ownerId: $user->getId()));
        return ApiResponse::success($response->toArray());
    }
}

