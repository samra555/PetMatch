<?php

declare(strict_types=1);

namespace App\Search\Presentation\Controller;

use App\Search\Application\UseCase\SearchNearby\SearchNearbyRequest;
use App\Search\Application\UseCase\SearchNearby\SearchNearbyUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/search/nearby', methods: ['GET'])]
final class SearchNearbyController
{
    public function __construct(private readonly SearchNearbyUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $response = ($this->useCase)(new SearchNearbyRequest(
            latitude:  (float) $request->query->get('lat', 0),
            longitude: (float) $request->query->get('lon', 0),
            radiusKm:  (int)   $request->query->get('radius', 10),
            species:           $request->query->get('species'),
        ));
        return ApiResponse::success($response->toArray());
    }
}

