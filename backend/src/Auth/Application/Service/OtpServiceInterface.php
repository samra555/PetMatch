<?php

declare(strict_types=1);

namespace App\Auth\Application\Service;

use App\Auth\Domain\Entity\EmailCode;

interface OtpServiceInterface
{
    /**
     * Создаёт OTP-код с rate-limit проверкой.
     * Возвращает сущность EmailCode (код внутри для отправки).
     */
    public function generate(string $email, string $purpose): EmailCode;

    /**
     * Проверяет OTP-код. Возвращает EmailCode при успехе.
     * Бросает ValidationException при ошибке.
     */
    public function verify(string $email, string $code, string $purpose): EmailCode;
}

