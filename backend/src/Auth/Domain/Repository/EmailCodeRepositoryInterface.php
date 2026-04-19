<?php

declare(strict_types=1);

namespace App\Auth\Domain\Repository;

use App\Auth\Domain\Entity\EmailCode;

interface EmailCodeRepositoryInterface
{
    public function save(EmailCode $code): void;

    public function update(EmailCode $code): void;

    /** Найти последний неиспользованный, не просроченный код по email и purpose */
    public function findActiveByEmail(string $email, string $purpose): ?EmailCode;

    /** Количество кодов, отправленных на email за последние N минут */
    public function countRecentByEmail(string $email, int $withinMinutes): int;

    /** Пометить все активные (не использованные) коды по email+purpose как использованные */
    public function invalidateActiveByEmail(string $email, string $purpose): void;
}

