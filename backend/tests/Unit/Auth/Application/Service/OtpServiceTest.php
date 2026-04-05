<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Application\Service;

use App\Auth\Application\Service\OtpService;
use App\Auth\Domain\Entity\EmailCode;
use App\Auth\Domain\Repository\EmailCodeRepositoryInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[CoversClass(OtpService::class)]
final class OtpServiceTest extends TestCase
{
    private EmailCodeRepositoryInterface&MockObject $repo;
    private OtpService $service;

    protected function setUp(): void
    {
        $this->repo    = $this->createMock(EmailCodeRepositoryInterface::class);
        $this->service = new OtpService($this->repo);
    }

    // =========================================================================
    // generate()
    // =========================================================================

    public function testGenerateCreatesAndSavesCode(): void
    {
        $this->repo->method('countRecentByEmail')->willReturn(0);
        $this->repo->expects($this->once())->method('invalidateActiveByEmail');
        $this->repo->expects($this->once())->method('save');

        $code = $this->service->generate('user@example.com', 'login');

        $this->assertInstanceOf(EmailCode::class, $code);
        $this->assertSame('user@example.com', $code->getEmail());
        $this->assertSame('login', $code->getPurpose());
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code->getCode());
    }

    public function testGenerateThrowsWhenRateLimitExceeded(): void
    {
        $this->repo->method('countRecentByEmail')->willReturn(3);

        $this->expectException(ValidationException::class);
        $this->service->generate('user@example.com', 'login');
    }

    public function testGenerateNormalizesEmailToLowercase(): void
    {
        $this->repo->method('countRecentByEmail')->willReturn(0);

        $code = $this->service->generate('USER@EXAMPLE.COM', 'register');

        // EmailCode::create нормализует email
        $this->assertSame('user@example.com', $code->getEmail());
    }

    public function testGenerateThrowsOnInvalidPurpose(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->generate('user@example.com', 'delete');
    }

    // =========================================================================
    // verify()
    // =========================================================================

    public function testVerifySucceedsWithCorrectCode(): void
    {
        $emailCode = $this->buildActiveCode('123456');
        $this->repo->method('findActiveByEmail')->willReturn($emailCode);
        $this->repo->expects($this->once())->method('update');

        $this->service->verify('test@example.com', '123456', 'login');

        // код помечается как использованный прямо в объекте
        $this->assertTrue($emailCode->isUsed());
    }

    public function testVerifyThrowsWhenNoCodeFound(): void
    {
        $this->repo->method('findActiveByEmail')->willReturn(null);

        $this->expectException(ValidationException::class);
        $this->service->verify('test@example.com', '123456', 'login');
    }

    public function testVerifyThrowsAndIncrementsAttemptsOnWrongCode(): void
    {
        $emailCode = $this->buildActiveCode('999999');
        $this->repo->method('findActiveByEmail')->willReturn($emailCode);
        $this->repo->expects($this->once())->method('update');

        try {
            $this->service->verify('test@example.com', '000000', 'login');
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('Неверный код', $e->getErrors()['code']);
            $this->assertSame(1, $emailCode->getAttempts());
        }
    }

    public function testVerifyThrowsWhenAttemptsExceeded(): void
    {
        $emailCode = $this->buildActiveCode('123456', attempts: 5, maxAttempts: 5);
        $this->repo->method('findActiveByEmail')->willReturn($emailCode);

        $this->expectException(ValidationException::class);
        $this->service->verify('test@example.com', '123456', 'login');
    }

    public function testVerifyThrowsOnInvalidPurpose(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->verify('test@example.com', '123456', 'unknown');
    }

    // =========================================================================
    // helpers
    // =========================================================================

    private function buildActiveCode(
        string $codeValue,
        int $attempts = 0,
        int $maxAttempts = 5,
    ): EmailCode {
        return EmailCode::hydrate(
            id:          Uuid::generate(),
            email:       'test@example.com',
            code:        $codeValue,
            purpose:     'login',
            attempts:    $attempts,
            maxAttempts: $maxAttempts,
            used:        false,
            expiresAt:   new DateTimeImmutable('+10 minutes'),
            createdAt:   new DateTimeImmutable(),
        );
    }
}

