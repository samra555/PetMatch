<?php

declare(strict_types=1);

namespace App\Pet\Application\UseCase\UploadPhoto;

use App\Pet\Domain\Entity\PetPhoto;
use App\Pet\Domain\Repository\PetPhotoRepositoryInterface;
use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Pet\Infrastructure\Storage\S3PhotoStorage;
use App\Shared\Domain\Exception\AccessDeniedException;
use App\Shared\Domain\Exception\NotFoundException;

final class UploadPhotoUseCase
{
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly PetPhotoRepositoryInterface $photoRepository,
        private readonly S3PhotoStorage $storage,
    ) {}

    public function __invoke(UploadPhotoRequest $request): UploadPhotoResponse
    {
        $pet = $this->petRepository->findById($request->petId);
        if ($pet === null) {
            throw new NotFoundException('Pet', (string) $request->petId);
        }
        if (!$pet->getOwnerId()->equals($request->requesterId)) {
            throw new AccessDeniedException();
        }

        $key  = sprintf('pets/%s/%s', $request->petId, $request->file->getClientOriginalName());
        $url  = $this->storage->upload($request->file->getRealPath(), $key);
        $photo = PetPhoto::create($request->petId, $url, $request->sortOrder);

        $this->photoRepository->save($photo);

        return new UploadPhotoResponse($photo);
    }
}

