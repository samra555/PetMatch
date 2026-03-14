<?php

declare(strict_types=1);

namespace App\Shared\Presentation;

use Symfony\Component\HttpFoundation\JsonResponse;

final class ApiResponse
{
    public static function success(mixed $data = null, int $status = 200): JsonResponse
    {
        return new JsonResponse(['success' => true, 'data' => $data], $status);
    }

    public static function error(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return new JsonResponse(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }

    public static function paginated(array $items, int $total, int $page, int $perPage): JsonResponse
    {
        return new JsonResponse([
            'success' => true,
            'data' => $items,
            'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage],
        ]);
    }
}

