<?php

declare(strict_types=1);

namespace App\User\Domain\Repository;

use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function findById(Uuid $id): ?User;
    public function findByEmail(Email $email): ?User;
    public function save(User $user): void;
    public function update(User $user): void;
}

