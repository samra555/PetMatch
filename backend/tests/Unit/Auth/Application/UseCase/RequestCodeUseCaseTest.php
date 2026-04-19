<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Application\UseCase;

use App\Auth\Application\Service\OtpServiceInterface;
use App\Auth\Application\UseCase\RequestCode\RequestCodeRequest;
use App\Auth\Application\UseCase\RequestCode\RequestCodeUseCase;
use App\Auth\Domain\Entity\EmailCode;
use App\Auth\Application\Port\AuthMailerInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Repository\UserRepositoryInterface;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequestCodeUseCase::class)]
final class RequestCodeUseCaseTest extends TestCase
{
    private OtpServiceInterface&MockObject $otpService;
    private AuthMailerInterface&MockObject $authMailer;
    private UserRepositoryInterface&MockObject $userRepository;
    private RequestCodeUseCase $useCase;

    protected function setUp(): void
    {
        $this->otpService     = $this->createMock(OtpServiceInterface::class);
        $this->authMailer     = $this->createMock(AuthMailerInterface::class);
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);

        $this->useCase = new RequestCodeUseCase(
            $this->otpService,
            $this->authMailer,
            $this->userRepository,
        );
    }

    // =========================================================================
    // purpose = login
    // =========================================================================

    public function testSendsCodeForLoginWhenUserExists(): void
    {
        $user = $this->makeUser('login@example.com');
        $this->userRepository->method('findByEmail')->willReturn($user);
        $this->otpService->method('generate')->willReturn($this->makeEmailCode('111111', 'login'));

        $this->authMailer
            ->expects($this->once())
            ->method('sendCode')
            ->with('login@example.com', '111111', 'login');

        $response = ($this->useCase)(new RequestCodeRequest('login@example.com', 'login'));

        $this->assertStringContainsString('login@example.com', $response->message);
        $this->assertSame(600, $response->ttlSeconds);
    }

    public function testLoginThrowsWhenUserNotFound(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new RequestCodeRequest('nobody@example.com', 'login'));
    }

    public function testLoginDoesNotSendMailWhenUserNotFound(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->authMailer->expects($this->never())->method('sendCode');

        try {
            ($this->useCase)(new RequestCodeRequest('nobody@example.com', 'login'));
        } catch (ValidationException) {}
    }

    // =========================================================================
    // purpose = register
    // =========================================================================

    public function testSendsCodeForRegisterWhenUserNotFound(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->otpService->method('generate')->willReturn($this->makeEmailCode('222222', 'register'));

        $this->authMailer
            ->expects($this->once())
            ->method('sendCode')
            ->with('new@example.com', '222222', 'register');

        $response = ($this->useCase)(new RequestCodeRequest('new@example.com', 'register'));

        $this->assertStringContainsString('new@example.com', $response->message);
    }

    public function testRegisterThrowsWhenUserAlreadyExists(): void
    {
        $user = $this->makeUser('existing@example.com');
        $this->userRepository->method('findByEmail')->willReturn($user);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new RequestCodeRequest('existing@example.com', 'register'));
    }

    public function testRegisterErrorContainsEmailField(): void
    {
        $user = $this->makeUser('existing@example.com');
        $this->userRepository->method('findByEmail')->willReturn($user);

        try {
            ($this->useCase)(new RequestCodeRequest('existing@example.com', 'register'));
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('email', $e->getErrors());
        }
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

