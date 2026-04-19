<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\Login;

use App\Auth\Application\Service\TokenServiceInterface;
use App\Auth\Domain\Service\PasswordHasherInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\User\Domain\Repository\UserRepositoryInterface;

final class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PasswordHasherInterface $passwordHasher,
        private readonly TokenServiceInterface $tokenService,
    ) {}

    public function __invoke(LoginRequest $request): LoginResponse
    {
        $email = Email::fromString($request->email);
        $user  = $this->userRepository->findByEmail($email);

        // 1. Пользователь не найден
        if ($user === null) {
            throw new ValidationException(['email' => 'Пользователь с таким email не найден']);
        }

        // 2. Пользователь зарегистрирован через OTP — у него нет пароля
        if ($user->getPasswordHash() === null) {
            throw new ValidationException(['password' => 'Этот аккаунт использует вход по коду из email']);
        }

        // 3. Пароль не совпадает
        if (!$this->passwordHasher->verify($request->password, $user->getPasswordHash())) {
            throw new ValidationException(['password' => 'Неверный пароль']);
        }

        $tokens = $this->tokenService->createTokenPair($user->getId());

        return new LoginResponse(
            accessToken:  $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            expiresIn:    $tokens['expires_in'],
        );
    }
}
