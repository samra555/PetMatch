<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\VerifyCode;

use App\Auth\Application\Service\OtpServiceInterface;
use App\Auth\Application\Service\TokenServiceInterface;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Event\UserRegisteredEvent;
use App\User\Domain\Repository\UserRepositoryInterface;

final class VerifyCodeUseCase
{
    public function __construct(
        private readonly OtpServiceInterface $otpService,
        private readonly TokenServiceInterface $tokenService,
        private readonly UserRepositoryInterface $userRepository,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(VerifyCodeRequest $request): VerifyCodeResponse
    {
        $email = Email::fromString($request->email);

        // Проверяем OTP
        $this->otpService->verify((string) $email, $request->code, $request->purpose);

        if ($request->purpose === 'login') {
            return $this->handleLogin($email);
        }

        return $this->handleRegister($email, $request->name);
    }

    private function handleLogin(Email $email): VerifyCodeResponse
    {
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw new ValidationException(['email' => 'Пользователь не найден']);
        }

        $tokens = $this->tokenService->createTokenPair($user->getId());

        return new VerifyCodeResponse(
            accessToken:  $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            expiresIn:    $tokens['expires_in'],
        );
    }

    private function handleRegister(Email $email, ?string $name): VerifyCodeResponse
    {
        if (empty($name)) {
            throw new ValidationException(['name' => 'Имя обязательно для регистрации']);
        }

        if ($this->userRepository->findByEmail($email) !== null) {
            throw new ValidationException(['email' => 'Пользователь с таким email уже существует']);
        }

        $user = User::create(
            id:           Uuid::generate(),
            email:        $email,
            passwordHash: null,
            name:         $name,
        );

        $this->userRepository->save($user);

        // TODO: создать обработчик для UserRegisteredEvent
        //   Например: src/Notification/Application/Listener/OnUserRegisteredWelcome.php
        //   Отправлять приветственное письмо / начислять бонусы / и т.д.
        //   #[AsMessageHandler] + __invoke(UserRegisteredEvent $event)
        $this->eventBus->publish(new UserRegisteredEvent($user->getId()));

        $tokens = $this->tokenService->createTokenPair($user->getId());

        return new VerifyCodeResponse(
            accessToken:  $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            expiresIn:    $tokens['expires_in'],
            userId:       (string) $user->getId(),
        );
    }
}

