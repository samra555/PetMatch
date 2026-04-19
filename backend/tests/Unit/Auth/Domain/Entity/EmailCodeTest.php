<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Domain\Entity;

use App\Auth\Domain\Entity\EmailCode;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EmailCode::class)]
final class EmailCodeTest extends TestCase
{
    // -------------------------------------------------------------------------
    // create()
    // -------------------------------------------------------------------------

    public function testCreateReturnsInstanceWithCorrectProperties(): void
    {
        $code = EmailCode::create('User@Example.COM', 'login', 10, 5);

        // email нормализуется в нижний регистр
        $this->assertSame('user@example.com', $code->getEmail());
        $this->assertSame('login', $code->getPurpose());
        $this->assertSame(0, $code->getAttempts());
        $this->assertSame(5, $code->getMaxAttempts());
        $this->assertFalse($code->isUsed());
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code->getCode());
    }

    public function testNewCodeIsNotExpired(): void
    {
        $code = EmailCode::create('a@b.com', 'login');
        $this->assertFalse($code->isExpired());
    }

    public function testNewCodeHasAttemptsLeft(): void
    {
        $code = EmailCode::create('a@b.com', 'login');
        $this->assertTrue($code->hasAttemptsLeft());
    }

    // -------------------------------------------------------------------------
    // matches()
    // -------------------------------------------------------------------------

    public function testMatchesReturnsTrueForCorrectCode(): void
    {
        $code = $this->buildHydratedCode('123456');
        $this->assertTrue($code->matches('123456'));
    }

    public function testMatchesReturnsFalseForWrongCode(): void
    {
        $code = $this->buildHydratedCode('123456');
        $this->assertFalse($code->matches('000000'));
    }

    // -------------------------------------------------------------------------
    // incrementAttempts() + hasAttemptsLeft()
    // -------------------------------------------------------------------------

    public function testIncrementAttemptsIncreasesByOne(): void
    {
        $code = $this->buildHydratedCode('123456', maxAttempts: 3);

        $code->incrementAttempts();
        $this->assertSame(1, $code->getAttempts());
        $this->assertTrue($code->hasAttemptsLeft());

        $code->incrementAttempts();
        $code->incrementAttempts();
        $this->assertSame(3, $code->getAttempts());
        $this->assertFalse($code->hasAttemptsLeft());
    }

    // -------------------------------------------------------------------------
    // markUsed()
    // -------------------------------------------------------------------------

    public function testMarkUsedSetsUsedToTrue(): void
    {
        $code = $this->buildHydratedCode('123456');
        $this->assertFalse($code->isUsed());

        $code->markUsed();
        $this->assertTrue($code->isUsed());
    }

    // -------------------------------------------------------------------------
    // isExpired()
    // -------------------------------------------------------------------------

    public function testExpiredCodeIsDetected(): void
    {
        $code = $this->buildHydratedCode(
            '123456',
            expiresAt: new DateTimeImmutable('-1 second'),
        );

        $this->assertTrue($code->isExpired());
    }

    // -------------------------------------------------------------------------
    // hydrate()
    // -------------------------------------------------------------------------

    public function testHydrateSetsAllProperties(): void
    {
        $id        = Uuid::generate();
        $expiresAt = new DateTimeImmutable('+10 minutes');
        $createdAt = new DateTimeImmutable();

        $code = EmailCode::hydrate($id, 'a@b.com', '654321', 'register', 2, 5, false, $expiresAt, $createdAt);

        $this->assertTrue($id->equals($code->getId()));
        $this->assertSame('a@b.com', $code->getEmail());
        $this->assertSame('654321', $code->getCode());
        $this->assertSame('register', $code->getPurpose());
        $this->assertSame(2, $code->getAttempts());
        $this->assertSame(5, $code->getMaxAttempts());
        $this->assertFalse($code->isUsed());
        $this->assertSame($expiresAt, $code->getExpiresAt());
        $this->assertSame($createdAt, $code->getCreatedAt());
    }

    // -------------------------------------------------------------------------
    // helpers
    // -------------------------------------------------------------------------

    private function buildHydratedCode(
        string $codeValue,
        int $maxAttempts = 5,
        int $attempts = 0,
        bool $used = false,
        DateTimeImmutable $expiresAt = null,
    ): EmailCode {
        return EmailCode::hydrate(
            id:          Uuid::generate(),
            email:       'test@example.com',
            code:        $codeValue,
            purpose:     'login',
            attempts:    $attempts,
            maxAttempts: $maxAttempts,
            used:        $used,
            expiresAt:   $expiresAt ?? new DateTimeImmutable('+10 minutes'),
            createdAt:   new DateTimeImmutable(),
        );
    }
}

