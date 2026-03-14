<?php

declare(strict_types=1);

namespace App\Auth\Domain\Repository;

use App\Auth\Domain\Entity\RefreshToken;

interface RefreshTokenRepositoryInterface
{
    public function findByToken(string $token): ?RefreshToken;
    public function save(RefreshToken $token): void;
    public function delete(RefreshToken $token): void;
}

