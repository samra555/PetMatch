<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\VerifyCode\VerifyCodeRequest;
use App\Auth\Application\UseCase\VerifyCode\VerifyCodeUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/verify-code', methods: ['POST'])]
final class VerifyCodeController
{
    public function __construct(private readonly VerifyCodeUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $response = ($this->useCase)(new VerifyCodeRequest(
            email:   $data['email'] ?? '',
            code:    $data['code'] ?? '',
            purpose: $data['purpose'] ?? '',
            name:    $data['name'] ?? null,
        ));

        return ApiResponse::success($response->toArray(), $data['purpose'] === 'register' ? 201 : 200);
    }
}

