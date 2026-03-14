<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UploadPhoto;

use App\Shared\Domain\ValueObject\Uuid;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class UploadPhotoRequest
{
    public function __construct(
        public readonly Uuid $petId,
        public readonly Uuid $requesterId,
        public readonly UploadedFile $file,
        public readonly int $sortOrder = 0,
    ) {}
}

