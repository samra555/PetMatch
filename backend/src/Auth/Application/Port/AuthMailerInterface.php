<?php

declare(strict_types=1);

namespace App\Auth\Application\Port;

interface AuthMailerInterface
{
    /**
     * Отправляет OTP-код на указанный email.
     *
     * @param string $purpose 'login' | 'register'
     */
    public function sendCode(string $toEmail, string $code, string $purpose): void;
}

