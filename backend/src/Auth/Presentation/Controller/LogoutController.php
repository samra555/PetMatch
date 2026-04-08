<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Controller;

use App\Auth\Presentation\Http\CookieTokenHelper;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/auth/logout', methods: ['POST'])]
final class LogoutController
{
    public function __invoke(Request $request): JsonResponse
    {
        $response = ApiResponse::success(['message' => 'Logged out successfully']);
        CookieTokenHelper::clearAuthCookies($response);

        return $response;
    }
}

