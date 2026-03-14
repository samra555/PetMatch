<?php

declare(strict_types=1);

namespace App\User\Application\Service;

use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Repository\UserRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class UserService
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function getOrFail(Uuid $id): User
    {
        $user = $this->userRepository->findById($id);
        if ($user === null) {
            throw new NotFoundException('User', (string) $id);
        }
        return $user;
    }
}

