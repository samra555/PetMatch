<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UploadPhoto;

use App\Pet\Domain\Entity\PetPhoto;

final class UploadPhotoResponse
{
    public function __construct(private readonly PetPhoto $photo) {}

    public function toArray(): array
    {
        return ['id' => (string) $this->photo->getId(), 'url' => $this->photo->getUrl()];
    }
}

