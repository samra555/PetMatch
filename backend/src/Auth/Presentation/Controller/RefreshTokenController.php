<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Application\UseCase\RefreshToken\RefreshTokenRequest;
use App\Auth\Application\UseCase\RefreshToken\RefreshTokenUseCase;
use App\Auth\Presentation\Http\CookieTokenHelper;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/refresh', methods: ['POST'])]
final class RefreshTokenController
{
    public function __construct(private readonly RefreshTokenUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        // Читаем refresh_token из httpOnly-куки (браузер шлёт её автоматически)
        // Fallback на тело запроса для мобильных клиентов / обратной совместимости
        $refreshToken = $request->cookies->get('refresh_token', '');
        if ($refreshToken === '') {
            $data = json_decode($request->getContent(), true) ?? [];
            $refreshToken = $data['refresh_token'] ?? '';
        }

        $refreshResponse = ($this->useCase)(new RefreshTokenRequest(
            refreshToken: $refreshToken,
        ));

        // Выставляем новые куки (rotate tokens)
        $response = ApiResponse::success(['token_type' => 'Bearer']);
        CookieTokenHelper::attachAuthCookies($response, $refreshResponse->toArray());

        return $response;
    }
}

