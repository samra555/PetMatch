<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Application\UseCase;

use App\Auth\Application\UseCase\Login\LoginRequest;
use App\Auth\Application\UseCase\Login\LoginUseCase;
use App\Auth\Application\Service\TokenServiceInterface;
use App\Auth\Domain\Service\PasswordHasherInterface;
use App\User\Domain\Entity\User;
use App\User\Domain\Repository\UserRepositoryInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class LoginUseCaseTest extends TestCase
{
    private UserRepositoryInterface&MockObject $userRepository;
    private PasswordHasherInterface&MockObject $passwordHasher;
    private TokenServiceInterface&MockObject $tokenService;
    private LoginUseCase $useCase;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->passwordHasher = $this->createMock(PasswordHasherInterface::class);
        $this->tokenService   = $this->createMock(TokenServiceInterface::class);
        $this->useCase = new LoginUseCase($this->userRepository, $this->passwordHasher, $this->tokenService);
    }

    public function testThrowsOnInvalidCredentials(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->expectException(ValidationException::class);
        ($this->useCase)(new LoginRequest('test@example.com', 'wrong'));
    }

    public function testThrowsWhenUserHasNoPasswordHash(): void
    {
        // Пользователь зарегистрирован через OTP — у него нет пароля
        $user = User::create(Uuid::generate(), Email::fromString('otp@example.com'), null, 'OTP User');
        $this->userRepository->method('findByEmail')->willReturn($user);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new LoginRequest('otp@example.com', 'any_password'));
    }

    public function testThrowsWhenPasswordIsIncorrect(): void
    {
        $user = User::create(Uuid::generate(), Email::fromString('test@example.com'), 'correct_hash', 'Test');
        $this->userRepository->method('findByEmail')->willReturn($user);
        $this->passwordHasher->method('verify')->willReturn(false);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new LoginRequest('test@example.com', 'wrong_password'));
    }

    public function testReturnsTokensOnSuccess(): void
    {
        $user = User::create(Uuid::generate(), Email::fromString('test@example.com'), 'hash', 'Test');
        $this->userRepository->method('findByEmail')->willReturn($user);
        $this->passwordHasher->method('verify')->willReturn(true);
        $this->tokenService->method('createTokenPair')->willReturn([
            'access_token' => 'access', 'refresh_token' => 'refresh', 'expires_in' => 3600,
        ]);

        $response = ($this->useCase)(new LoginRequest('test@example.com', 'password'));
        $this->assertSame('access', $response->accessToken);
    }
}

