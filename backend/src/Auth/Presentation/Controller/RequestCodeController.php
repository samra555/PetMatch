<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\RequestCode\RequestCodeRequest;
use App\Auth\Application\UseCase\RequestCode\RequestCodeUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/request-code', methods: ['POST'])]
final class RequestCodeController
{
    public function __construct(private readonly RequestCodeUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $response = ($this->useCase)(new RequestCodeRequest(
            email:   $data['email'] ?? '',
            purpose: $data['purpose'] ?? '',
        ));

        return ApiResponse::success($response->toArray());
    }
}

