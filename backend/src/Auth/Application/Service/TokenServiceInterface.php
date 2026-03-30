<?php

declare(strict_types=1);

namespace App\Auth\Application\Service;

use App\Shared\Domain\ValueObject\Uuid;

interface TokenServiceInterface
{
    /**
     * Создаёт пару токенов (access + refresh) для пользователя.
     * Возвращает массив: access_token, refresh_token, expires_in.
     */
    public function createTokenPair(Uuid $userId): array;
}

