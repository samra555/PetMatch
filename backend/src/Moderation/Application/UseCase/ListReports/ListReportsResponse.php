<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\ListReports;

final class ListReportsResponse
{
    public function __construct(private readonly array $reports) {}

    public function toArray(): array
    {
        return array_map(fn($r) => [
            'id'          => (string)$r->getId(),
            'target_type' => $r->getTargetType(),
            'target_id'   => (string)$r->getTargetId(),
            'reason'      => $r->getReason(),
            'status'      => $r->getStatus(),
            'created_at'  => $r->getCreatedAt()->format(\DateTimeInterface::ATOM),
        ], $this->reports);
    }
}

