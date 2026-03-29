<?php

declare(strict_types=1);

namespace App\Moderation\Presentation\Controller;

use App\Moderation\Application\UseCase\CreateReport\CreateReportRequest;
use App\Moderation\Application\UseCase\CreateReport\CreateReportUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Auth\Infrastructure\Security\SecurityUser;

#[Route('/api/v1/reports', methods: ['POST'])]
final class CreateReportController
{
    public function __construct(private readonly CreateReportUseCase $useCase) {}

    public function __invoke(Request $request, #[CurrentUser] SecurityUser $user): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $response = ($this->useCase)(new CreateReportRequest(
            reporterId:  $user->getId(),
            targetType:  $data['target_type'] ?? '',
            targetId:    Uuid::fromString($data['target_id'] ?? ''),
            reason:      $data['reason'] ?? '',
        ));
        return ApiResponse::success($response->toArray(), 201);
    }
}

