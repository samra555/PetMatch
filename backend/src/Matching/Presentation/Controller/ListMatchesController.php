<?php

declare(strict_types=1);

namespace App\Matching\Presentation\Controller;

use App\Matching\Application\UseCase\ListMatches\ListMatchesRequest;
use App\Matching\Application\UseCase\ListMatches\ListMatchesUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/matches', methods: ['GET'])]
final class ListMatchesController
{
    public function __construct(private readonly ListMatchesUseCase $useCase) {}

    public function __invoke(#[CurrentUser] SecurityUser $user): JsonResponse
    {
        $response = ($this->useCase)(new ListMatchesRequest($user->getId()));
        return ApiResponse::success($response->toArray());
    }
}

