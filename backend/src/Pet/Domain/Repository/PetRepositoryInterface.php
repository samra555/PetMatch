<?php

declare(strict_types=1);

namespace App\Pet\Domain\Repository;

use App\Pet\Domain\Entity\Pet;
use App\Shared\Domain\ValueObject\Uuid;

interface PetRepositoryInterface
{
    public function findById(Uuid $id): ?Pet;
    public function findByOwnerId(Uuid $ownerId): array;
    public function save(Pet $pet): void;
    public function update(Pet $pet): void;
    public function delete(Uuid $id): void;
}

