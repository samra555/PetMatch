<?php

declare(strict_types=1);

namespace App\Moderation\Presentation\Controller;

use App\Moderation\Application\UseCase\ListReports\ListReportsRequest;
use App\Moderation\Application\UseCase\ListReports\ListReportsUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/admin/reports', methods: ['GET'])]
final class ListReportsController
{
    public function __construct(private readonly ListReportsUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $response = ($this->useCase)(new ListReportsRequest(page: (int)$request->query->get('page', 1)));
        return ApiResponse::success($response->toArray());
    }
}

