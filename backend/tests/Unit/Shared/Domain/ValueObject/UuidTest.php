<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain\ValueObject;

use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class UuidTest extends TestCase
{
    public function testGeneratesValidUuid(): void
    {
        $uuid = Uuid::generate();
        // generate() использует UUIDv7 (временно-упорядоченный): версия = 7
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            (string) $uuid
        );
    }

    public function testFromStringRoundTrip(): void
    {
        $uuid = Uuid::generate();
        $this->assertTrue($uuid->equals(Uuid::fromString((string)$uuid)));
    }

    public function testThrowsOnInvalidUuid(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Uuid::fromString('not-a-uuid');
    }
}

