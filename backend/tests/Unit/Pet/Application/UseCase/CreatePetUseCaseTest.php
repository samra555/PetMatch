<?php

declare(strict_types=1);

namespace App\Tests\Unit\Pet\Application\UseCase;

use App\Pet\Application\UseCase\CreatePet\CreatePetRequest;
use App\Pet\Application\UseCase\CreatePet\CreatePetUseCase;
use App\Pet\Domain\Repository\PetRepositoryInterface;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class CreatePetUseCaseTest extends TestCase
{
    public function testCreatesPet(): void
    {
        $repository = $this->createMock(PetRepositoryInterface::class);
        $repository->expects($this->once())->method('save');
        $eventBus = $this->createMock(EventBusInterface::class);
        $eventBus->expects($this->once())->method('publish');

        $useCase = new CreatePetUseCase($repository, $eventBus);
        $response = $useCase(new CreatePetRequest(
            ownerId: Uuid::generate(),
            name: 'Buddy',
            species: 'dog',
            breed: 'Labrador',
            gender: 'male',
            ageMonths: 12,
        ));

        $this->assertSame('Buddy', $response->toArray()['name']);
    }
}

