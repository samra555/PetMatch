<?php

declare(strict_types=1);

namespace App\Matching\Presentation\Controller;

use App\Matching\Application\UseCase\Discover\DiscoverRequest;
use App\Matching\Application\UseCase\Discover\DiscoverUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/discover', methods: ['GET'])]
final class DiscoverController
{
    public function __construct(private readonly DiscoverUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)(new DiscoverRequest(
            petId:   $user->getId(),
            species: $request->query->get('species'),
            limit:   (int)$request->query->get('limit', 10),
        ));
        return ApiResponse::success($response->toArray());
    }
}

