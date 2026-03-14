<?php

declare(strict_types=1);

namespace App\Search\Presentation\Controller;

use App\Search\Application\UseCase\SearchPets\SearchPetsRequest;
use App\Search\Application\UseCase\SearchPets\SearchPetsUseCase;
use App\Search\Domain\ValueObject\SearchCriteria;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/search/pets', methods: ['GET'])]
final class SearchPetsController
{
    public function __construct(private readonly SearchPetsUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $criteria = new SearchCriteria(
            species:   $request->query->get('species'),
            breed:     $request->query->get('breed'),
            gender:    $request->query->get('gender'),
            page:      (int) $request->query->get('page', 1),
            perPage:   (int) $request->query->get('per_page', 20),
        );
        $response = ($this->useCase)(new SearchPetsRequest($criteria));
        return ApiResponse::success($response->toArray());
    }
}

