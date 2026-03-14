<?php

declare(strict_types=1);

namespace App\User\Application\UseCase\GetProfile;

use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Repository\UserRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class GetProfileUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function __invoke(Uuid $userId): GetProfileResponse
    {
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            throw new NotFoundException('User', (string) $userId);
        }
        return new GetProfileResponse($user);
    }
}

