<?php

declare(strict_types=1);

namespace App\User\Application\UseCase\UpdateProfile;

use App\Shared\Domain\ValueObject\Uuid;

final class UpdateProfileRequest
{
    public function __construct(
        public readonly Uuid $userId,
        public readonly ?string $name,
        public readonly ?float $latitude,
        public readonly ?float $longitude,
    ) {}
}

