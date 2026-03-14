<?php

declare(strict_types=1);

namespace App\Moderation\Presentation\Controller;

use App\Moderation\Application\UseCase\ResolveReport\ResolveReportRequest;
use App\Moderation\Application\UseCase\ResolveReport\ResolveReportUseCase;
use App\Shared\Domain\ValueObject\Uuid;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/admin/reports/{id}/resolve', methods: ['POST'])]
final class ResolveReportController
{
    public function __construct(private readonly ResolveReportUseCase $useCase) {}

    public function __invoke(string $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        ($this->useCase)(new ResolveReportRequest(
            reportId:   Uuid::fromString($id),
            resolution: $data['resolution'] ?? 'resolved',
        ));
        return ApiResponse::success(null);
    }
}

