<?php

declare(strict_types=1);

namespace App\Matching\Domain\Repository;

use App\Matching\Domain\Entity\Match;
use App\Shared\Domain\ValueObject\Uuid;

interface MatchRepositoryInterface
{
    public function findById(Uuid $id): ?Match;
    public function findByPetId(Uuid $petId): array;
    public function save(Match $match): void;
    public function delete(Uuid $id): void;
}

