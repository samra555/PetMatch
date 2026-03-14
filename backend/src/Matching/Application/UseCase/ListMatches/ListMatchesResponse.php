<?php

declare(strict_types=1);

namespace App\Matching\Application\UseCase\ListMatches;

final class ListMatchesResponse
{
    public function __construct(private readonly array $matches) {}

    public function toArray(): array
    {
        return array_map(fn($m) => [
            'id'         => (string)$m->getId(),
            'pet_id_1'   => (string)$m->getPetId1(),
            'pet_id_2'   => (string)$m->getPetId2(),
            'matched_at' => $m->getMatchedAt()->format(\DateTimeInterface::ATOM),
        ], $this->matches);
    }
}

