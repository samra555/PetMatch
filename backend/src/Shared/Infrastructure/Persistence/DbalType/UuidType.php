<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Persistence\DbalType;

use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\GuidType;

final class UuidType extends GuidType
{
    public const NAME = 'uuid';

    public function getName(): string
    {
        return self::NAME;
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Uuid
    {
        if ($value === null) return null;
        return Uuid::fromString((string) $value);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if ($value === null) return null;
        return $value instanceof Uuid ? $value->getValue() : (string) $value;
    }
}

