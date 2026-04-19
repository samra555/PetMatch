<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\RequestCode;

use App\Auth\Application\Port\AuthMailerInterface;
use App\Auth\Application\Service\OtpServiceInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\User\Domain\Repository\UserRepositoryInterface;

final class RequestCodeUseCase
{
    public function __construct(
        private readonly OtpServiceInterface $otpService,
        private readonly AuthMailerInterface $authMailer,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function __invoke(RequestCodeRequest $request): RequestCodeResponse
    {
        $email = Email::fromString($request->email);

        // Для login — пользователь должен существовать
        if ($request->purpose === 'login') {
            $user = $this->userRepository->findByEmail($email);
            if ($user === null) {
                throw new ValidationException(['email' => 'Пользователь с таким email не найден']);
            }
        }

        // Для register — пользователь НЕ должен существовать
        if ($request->purpose === 'register') {
            $user = $this->userRepository->findByEmail($email);
            if ($user !== null) {
                throw new ValidationException(['email' => 'Пользователь с таким email уже зарегистрирован']);
            }
        }

        // Генерируем OTP (rate-limit внутри)
        $code = $this->otpService->generate((string) $email, $request->purpose);

        // Отправляем письмо
        $this->authMailer->sendCode((string) $email, $code->getCode(), $request->purpose);

        return new RequestCodeResponse(
            message:    'Код отправлен на ' . (string) $email,
            ttlSeconds: 600, // 10 min
        );
    }
}

