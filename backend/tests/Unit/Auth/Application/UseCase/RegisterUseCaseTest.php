<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Application\UseCase;

use App\Auth\Application\UseCase\Register\RegisterRequest;
use App\Auth\Application\UseCase\Register\RegisterUseCase;
use App\Auth\Domain\Service\PasswordHasherInterface;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Event\UserRegisteredEvent;
use App\User\Domain\Repository\UserRepositoryInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegisterUseCase::class)]
final class RegisterUseCaseTest extends TestCase
{
    private UserRepositoryInterface&MockObject $userRepository;
    private PasswordHasherInterface&MockObject $passwordHasher;
    private EventBusInterface&MockObject $eventBus;
    private RegisterUseCase $useCase;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->passwordHasher = $this->createMock(PasswordHasherInterface::class);
        $this->eventBus       = $this->createMock(EventBusInterface::class);

        $this->useCase = new RegisterUseCase(
            $this->userRepository,
            $this->passwordHasher,
            $this->eventBus,
        );
    }

    // =========================================================================
    // Успешная регистрация
    // =========================================================================

    public function testSuccessfulRegistrationReturnsUserData(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->passwordHasher->method('hash')->willReturn('hashed_password');
        $this->userRepository->expects($this->once())->method('save');
        $this->eventBus->expects($this->once())->method('publish');

        $response = ($this->useCase)(new RegisterRequest('new@example.com', 'password123', 'John'));

        $this->assertSame('new@example.com', $response->email);
        $this->assertNotEmpty($response->userId);
    }

    public function testHashesPasswordBeforeSaving(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->passwordHasher
            ->expects($this->once())
            ->method('hash')
            ->with('secret_pass')
            ->willReturn('$2y$hashed');

        ($this->useCase)(new RegisterRequest('a@b.com', 'secret_pass', 'Alice'));
    }

    public function testPublishesUserRegisteredEvent(): void
    {
        $this->userRepository->method('findByEmail')->willReturn(null);
        $this->passwordHasher->method('hash')->willReturn('hash');

        $this->eventBus
            ->expects($this->once())
            ->method('publish')
            ->with($this->isInstanceOf(UserRegisteredEvent::class));

        ($this->useCase)(new RegisterRequest('a@b.com', 'pass', 'Alice'));
    }

    // =========================================================================
    // Email уже занят
    // =========================================================================

    public function testThrowsWhenEmailAlreadyInUse(): void
    {
        $existingUser = User::create(
            Uuid::generate(),
            Email::fromString('existing@example.com'),
            'hash',
            'Existing',
        );
        $this->userRepository->method('findByEmail')->willReturn($existingUser);

        $this->expectException(ValidationException::class);
        ($this->useCase)(new RegisterRequest('existing@example.com', 'pass', 'Bob'));
    }

    public function testEmailAlreadyInUseErrorContainsField(): void
    {
        $existingUser = User::create(
            Uuid::generate(),
            Email::fromString('taken@example.com'),
            'hash',
            'Taken',
        );
        $this->userRepository->method('findByEmail')->willReturn($existingUser);

        try {
            ($this->useCase)(new RegisterRequest('taken@example.com', 'pass', 'Bob'));
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('email', $e->getErrors());
        }
    }

    // =========================================================================
    // Репозиторий не вызывается при ошибке
    // =========================================================================

    public function testRepositorySaveIsNotCalledWhenEmailTaken(): void
    {
        $existingUser = User::create(
            Uuid::generate(),
            Email::fromString('taken@example.com'),
            'hash',
            'Taken',
        );
        $this->userRepository->method('findByEmail')->willReturn($existingUser);
        $this->userRepository->expects($this->never())->method('save');

        try {
            ($this->useCase)(new RegisterRequest('taken@example.com', 'pass', 'Bob'));
        } catch (ValidationException) {}
    }
}

