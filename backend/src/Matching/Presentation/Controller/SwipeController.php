<?php

declare(strict_types=1);

namespace App\Matching\Presentation\Controller;

use App\Matching\Application\UseCase\Swipe\SwipeRequest;
use App\Matching\Application\UseCase\Swipe\SwipeUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/discover/swipe', methods: ['POST'])]
final class SwipeController
{
    public function __construct(private readonly SwipeUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $response = ($this->useCase)(new SwipeRequest(
            swiperId:     $user->getId(),
            targetPetId:  Uuid::fromString($data['target_pet_id'] ?? ''),
            liked:        (bool)($data['liked'] ?? false),
        ));
        return ApiResponse::success($response->toArray());
    }
}

