<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\Unmatch;

use App\Matching\Domain\Repository\MatchRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class UnmatchUseCase
{
    public function __construct(private readonly MatchRepositoryInterface $matchRepository) {}

    public function __invoke(UnmatchRequest $request): void
    {
        $match = $this->matchRepository->findById($request->matchId);
        if ($match === null) {
            throw new NotFoundException('Match', (string)$request->matchId);
        }
        $this->matchRepository->delete($request->matchId);
    }
}

