<?php

declare(strict_types=1);

namespace App\Pet\Domain\Repository;

use App\Pet\Domain\Entity\PetPhoto;
use App\Shared\Domain\ValueObject\Uuid;

interface PetPhotoRepositoryInterface
{
    public function findByPetId(Uuid $petId): array;
    public function save(PetPhoto $photo): void;
    public function delete(Uuid $id): void;
}

