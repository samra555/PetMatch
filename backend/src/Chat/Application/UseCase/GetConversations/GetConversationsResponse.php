<?php

declare(strict_types=1);

namespace App\Chat\Application\UseCase\GetConversations;

final class GetConversationsResponse
{
    public function __construct(private readonly array $conversations) {}

    public function toArray(): array
    {
        return array_map(fn($c) => [
            'id'       => (string)$c->getId(),
            'match_id' => (string)$c->getMatchId(),
        ], $this->conversations);
    }
}

