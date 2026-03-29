<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use InvalidArgumentException;
use Ramsey\Uuid\Uuid as RamseyUuid;

final class Uuid
{
    private function __construct(private readonly string $value) {}

    /**
     * Генерирует UUIDv7 — временно-упорядоченный UUID.
     * В отличие от UUIDv4 (случайного), v7 монотонно возрастает,
     * что исключает фрагментацию B-tree индекса в PostgreSQL.
     */
    public static function generate(): self
    {
        return new self((string) RamseyUuid::uuid7());
    }

    /**
     * Принимает любую каноническую форму UUID (v1–v8).
     * Regex намеренно не фиксирует версию, чтобы корректно читать
     * старые строки с UUIDv4 и новые с UUIDv7.
     */
    public static function fromString(string $value): self
    {
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $value)) {
            throw new InvalidArgumentException("Invalid UUID: $value");
        }
        return new self(strtolower($value));
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}

