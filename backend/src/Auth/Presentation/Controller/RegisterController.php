<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\Register\RegisterRequest;
use App\Auth\Application\UseCase\Register\RegisterUseCase;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/register', methods: ['POST'])]
final class RegisterController
{
    public function __construct(private readonly RegisterUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $response = ($this->useCase)(new RegisterRequest(
            email:    $data['email'] ?? '',
            password: $data['password'] ?? '',
            name:     $data['name'] ?? '',
            code:     $data['code'] ?? '',
        ));

        return ApiResponse::success($response->toArray(), 201);
    }
}

