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

        if ($user === null || $user->getPasswordHash() === null || !$this->passwordHasher->verify($request->password, $user->getPasswordHash())) {
            throw new ValidationException(['credentials' => 'Invalid email or password']);
        }

        $tokens = $this->tokenService->createTokenPair($user->getId());

        return new LoginResponse(
            accessToken:  $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            expiresIn:    $tokens['expires_in'],
        );
    }
}

