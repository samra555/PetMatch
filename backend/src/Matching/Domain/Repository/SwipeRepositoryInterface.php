<?php

declare(strict_types=1);

namespace App\Matching\Domain\Repository;

use App\Matching\Domain\Entity\Swipe;
use App\Shared\Domain\ValueObject\Uuid;

interface SwipeRepositoryInterface
{
    public function findBySwiperId(Uuid $swiperId): array;
    public function findMutualLike(Uuid $petA, Uuid $petB): bool;
    public function save(Swipe $swipe): void;
}

