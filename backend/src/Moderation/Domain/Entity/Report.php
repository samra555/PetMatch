<?php

declare(strict_types=1);

namespace App\Moderation\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class Report
{
    private function __construct(
        private readonly Uuid $id,
        private readonly Uuid $reporterId,
        private readonly string $targetType,
        private readonly Uuid $targetId,
        private readonly string $reason,
        private string $status,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Uuid $reporterId, string $targetType, Uuid $targetId, string $reason): self
    {
        return new self(Uuid::generate(), $reporterId, $targetType, $targetId, $reason, 'pending', new DateTimeImmutable());
    }

    public function resolve(string $resolution): void { $this->status = $resolution; }

    public function getId(): Uuid { return $this->id; }
    public function getReporterId(): Uuid { return $this->reporterId; }
    public function getTargetType(): string { return $this->targetType; }
    public function getTargetId(): Uuid { return $this->targetId; }
    public function getReason(): string { return $this->reason; }
    public function getStatus(): string { return $this->status; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

