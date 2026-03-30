<?php

declare(strict_types=1);

namespace App\Auth\Application\Service;

use App\Auth\Domain\Entity\EmailCode;
use App\Auth\Domain\Repository\EmailCodeRepositoryInterface;
use App\Shared\Domain\Exception\ValidationException;

final class OtpService implements OtpServiceInterface
{
    private const MAX_SENDS_PER_WINDOW = 3;
    private const WINDOW_MINUTES       = 15;
    private const CODE_TTL_MINUTES     = 10;

    public function __construct(
        private readonly EmailCodeRepositoryInterface $emailCodeRepository,
    ) {}

    /**
     * Создаёт OTP-код, проверяя rate-limit.
     * Возвращает сущность EmailCode (код внутри для отправки по email).
     */
    public function generate(string $email, string $purpose): EmailCode
    {
        $this->assertValidPurpose($purpose);

        $recentCount = $this->emailCodeRepository->countRecentByEmail($email, self::WINDOW_MINUTES);

        if ($recentCount >= self::MAX_SENDS_PER_WINDOW) {
            throw new ValidationException([
                'email' => sprintf(
                    'Слишком много запросов кода. Подождите %d минут.',
                    self::WINDOW_MINUTES
                ),
            ]);
        }

        $code = EmailCode::create($email, $purpose, self::CODE_TTL_MINUTES);

        // Инвалидируем все предыдущие активные коды для этого email+purpose,
        // чтобы пользователь всегда работал с последним выданным кодом.
        $this->emailCodeRepository->invalidateActiveByEmail($email, $purpose);

        $this->emailCodeRepository->save($code);

        return $code;
    }

    /**
     * Проверяет код. Возвращает EmailCode при успехе.
     * Бросает ValidationException при ошибке.
     */
    public function verify(string $email, string $code, string $purpose): EmailCode
    {
        $this->assertValidPurpose($purpose);

        $emailCode = $this->emailCodeRepository->findActiveByEmail($email, $purpose);

        if ($emailCode === null) {
            throw new ValidationException(['code' => 'Код не найден или истёк. Запросите новый.']);
        }

        if (!$emailCode->hasAttemptsLeft()) {
            throw new ValidationException(['code' => 'Превышено число попыток. Запросите новый код.']);
        }

        if (!$emailCode->matches($code)) {
            $emailCode->incrementAttempts();
            $this->emailCodeRepository->update($emailCode);

            $left = $emailCode->getMaxAttempts() - $emailCode->getAttempts();
            throw new ValidationException([
                'code' => "Неверный код. Осталось попыток: {$left}.",
            ]);
        }

        $emailCode->markUsed();
        $this->emailCodeRepository->update($emailCode);

        return $emailCode;
    }

    private function assertValidPurpose(string $purpose): void
    {
        if (!in_array($purpose, ['login', 'register'], true)) {
            throw new ValidationException(['purpose' => 'Допустимые значения: login, register']);
        }
    }
}

