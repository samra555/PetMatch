<?php

declare(strict_types=1);

namespace App\User\Application\UseCase\UpdateProfile;

use App\Shared\Domain\Exception\NotFoundException;
use App\Shared\Domain\ValueObject\GeoPoint;
use App\User\Domain\Repository\UserRepositoryInterface;

final class UpdateProfileUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function __invoke(UpdateProfileRequest $request): UpdateProfileResponse
    {
        $user = $this->userRepository->findById($request->userId);
        if ($user === null) {
            throw new NotFoundException('User', (string) $request->userId);
        }

        $location = ($request->latitude !== null && $request->longitude !== null)
            ? new GeoPoint($request->latitude, $request->longitude)
            : null;

        $user->updateProfile($request->name ?? $user->getName(), $location);
        $this->userRepository->update($user);

        return new UpdateProfileResponse($user);
    }
}

