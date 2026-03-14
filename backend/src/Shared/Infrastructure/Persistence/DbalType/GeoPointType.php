<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Persistence\DbalType;

use App\Shared\Domain\ValueObject\GeoPoint;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class GeoPointType extends Type
{
    public const NAME = 'geo_point';

    public function getName(): string { return self::NAME; }

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return 'POINT';
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?GeoPoint
    {
        if ($value === null) return null;
        [$lat, $lon] = explode(',', str_replace(['POINT(', ')'], '', $value));
        return new GeoPoint((float) $lat, (float) $lon);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if ($value === null) return null;
        if ($value instanceof GeoPoint) {
            return "POINT({$value->latitude},{$value->longitude})";
        }
        return (string) $value;
    }
}

