<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Application\UseCase;

use App\Auth\Application\Service\OtpServiceInterface;
use App\Auth\Application\Service\TokenServiceInterface;
use App\Auth\Application\UseCase\VerifyCode\VerifyCodeRequest;
use App\Auth\Application\UseCase\VerifyCode\VerifyCodeUseCase;
use App\Auth\Domain\Entity\EmailCode;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Event\UserRegisteredEvent;
use App\User\Domain\Repository\UserRepositoryInterface;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[CoversClass(VerifyCodeUseCase::class)]
final class VerifyCodeUseCaseTest extends TestCase
{
    private OtpServiceInterface&MockObject $otpService;
    private TokenServiceInterface&MockObject $tokenService;
    private UserRepositoryInterface&MockObject $userRepository;
    private EventBusInterface&MockObject $eventBus;
    private VerifyCodeUseCase $useCase;

    protected function setUp(): void
    {
        $this->otpService     = $this->createMock(OtpServiceInterface::class);
        $this->tokenService   = $this->createMock(TokenServiceInterface::class);
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->eventBus       = $this->createMock(EventBusInterface::class);

        $this->useCase = new VerifyCodeUseCase(
            $this->otpService,
            $this->tokenService,
            $this->userRepository,
            $this->eventBus,
        );
    }

    // =========================================================================
    // Login flow
    // =========================================================================

    public function testLoginFlowVerifiesCodeAndReturnsTokens(): void
    {
        $user      = $this->makeUser('login@example.com');
        $emailCode = $this->makeEmailCode('123456', 'login');

        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn($user);
        $this->tokenService->method('createTokenPair')->willReturn([
            'access_token'  => 'access_jwt',
            'refresh_token' => 'refresh_jwt',
            'expires_in'    => 3600,
        ]);

        $response = ($this->useCase)(new VerifyCodeRequest('login@example.com', '123456', 'login'));

        $this->assertSame('access_jwt', $response->accessToken);
        $this->assertSame('refresh_jwt', $response->refreshToken);
        $this->assertSame(3600, $response->expiresIn);
    }

    public function testLoginFlowThrowsWhenUserNotFound(): void
    {
        $emailCode = $this->makeEmailCode('123456', 'login');
        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn(null);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new VerifyCodeRequest('ghost@example.com', '123456', 'login'));
    }

    public function testLoginFlowOtpVerifyIsCalledWithCorrectArguments(): void
    {
        $user      = $this->makeUser('user@example.com');
        $emailCode = $this->makeEmailCode('654321', 'login');

        $this->otpService
            ->expects($this->once())
            ->method('verify')
            ->with('user@example.com', '654321', 'login')
            ->willReturn($emailCode);

        $this->userRepository->method('findByEmail')->willReturn($user);
        $this->tokenService->method('createTokenPair')->willReturn([
            'access_token' => 'tok', 'refresh_token' => 'ref', 'expires_in' => 3600,
        ]);

        ($this->useCase)(new VerifyCodeRequest('user@example.com', '654321', 'login'));
    }

    // =========================================================================
    // Register flow
    // =========================================================================

    public function testRegisterFlowCreatesUserAndReturnsTokens(): void
    {
        $emailCode = $this->makeEmailCode('111111', 'register');

        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->userRepository->expects($this->once())->method('save');
        $this->eventBus->expects($this->once())->method('publish')
            ->with($this->isInstanceOf(UserRegisteredEvent::class));
        $this->tokenService->method('createTokenPair')->willReturn([
            'access_token'  => 'new_access',
            'refresh_token' => 'new_refresh',
            'expires_in'    => 3600,
        ]);

        $response = ($this->useCase)(new VerifyCodeRequest('new@example.com', '111111', 'register', 'Alice'));

        $this->assertSame('new_access', $response->accessToken);
        $this->assertNotEmpty($response->userId);
    }

    public function testRegisterFlowThrowsWhenNameIsEmpty(): void
    {
        $emailCode = $this->makeEmailCode('111111', 'register');
        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn(null);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new VerifyCodeRequest('new@example.com', '111111', 'register', null));
    }

    public function testRegisterFlowThrowsWhenNameIsBlank(): void
    {
        $emailCode = $this->makeEmailCode('111111', 'register');
        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn(null);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new VerifyCodeRequest('new@example.com', '111111', 'register', ''));
    }

    public function testRegisterFlowThrowsWhenUserAlreadyExists(): void
    {
        $emailCode    = $this->makeEmailCode('111111', 'register');
        $existingUser = $this->makeUser('exists@example.com');

        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn($existingUser);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new VerifyCodeRequest('exists@example.com', '111111', 'register', 'Bob'));
    }

    public function testRegisterFlowDoesNotSaveWhenUserExists(): void
    {
        $emailCode    = $this->makeEmailCode('111111', 'register');
        $existingUser = $this->makeUser('exists@example.com');

        $this->otpService->method('verify')->willReturn($emailCode);
        $this->userRepository->method('findByEmail')->willReturn($existingUser);
        $this->userRepository->expects($this->never())->method('save');

        try {
            ($this->useCase)(new VerifyCodeRequest('exists@example.com', '111111', 'register', 'Bob'));
        } catch (ValidationException) {}
    }

    // =========================================================================
    // helpers
    // =========================================================================

    private function makeUser(string $email): User
    {
        return User::create(Uuid::generate(), Email::fromString($email), 'hash', 'Test');
    }

    private function makeEmailCode(string $value, string $purpose): EmailCode
    {
        return EmailCode::hydrate(
            id:          Uuid::generate(),
            email:       'test@example.com',
            code:        $value,
            purpose:     $purpose,
            attempts:    0,
            maxAttempts: 5,
            used:        false,
            expiresAt:   new DateTimeImmutable('+10 minutes'),
            createdAt:   new DateTimeImmutable(),
        );
    }
}

