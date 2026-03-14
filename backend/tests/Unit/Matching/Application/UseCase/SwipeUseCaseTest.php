<?php

declare(strict_types=1);

namespace App\Tests\Unit\Matching\Application\UseCase;

use App\Matching\Application\UseCase\Swipe\SwipeRequest;
use App\Matching\Application\UseCase\Swipe\SwipeUseCase;
use App\Matching\Domain\Repository\MatchRepositoryInterface;
use App\Matching\Domain\Repository\SwipeRepositoryInterface;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class SwipeUseCaseTest extends TestCase
{
    public function testSwipeWithNoMutualLike(): void
    {
        $swipeRepo = $this->createMock(SwipeRepositoryInterface::class);
        $swipeRepo->method('findMutualLike')->willReturn(false);
        $matchRepo = $this->createMock(MatchRepositoryInterface::class);
        $matchRepo->expects($this->never())->method('save');
        $eventBus = $this->createMock(EventBusInterface::class);

        $useCase = new SwipeUseCase($swipeRepo, $matchRepo, $eventBus);
        $response = $useCase(new SwipeRequest(Uuid::generate(), Uuid::generate(), true));

        $this->assertFalse($response->isMatch);
    }
}

