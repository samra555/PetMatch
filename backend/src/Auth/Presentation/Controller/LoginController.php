<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\Login\LoginRequest;
use App\Auth\Application\UseCase\Login\LoginUseCase;
use App\Auth\Presentation\Http\CookieTokenHelper;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/login', methods: ['POST'])]
final class LoginController
{
    public function __construct(private readonly LoginUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $loginResponse = ($this->useCase)(new LoginRequest(
            email: $data['email'] ?? '',
            password: $data['password'] ?? '',
        ));

        // Токены уходят в httpOnly-куки, не в тело ответа
        $response = ApiResponse::success(['token_type' => 'Bearer']);
        CookieTokenHelper::attachAuthCookies($response, $loginResponse->toArray());

        return $response;
    }
}

