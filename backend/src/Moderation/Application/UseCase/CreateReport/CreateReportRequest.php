<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\CreateReport;

use App\Shared\Domain\ValueObject\Uuid;

final class CreateReportRequest
{
    public function __construct(
        public readonly Uuid $reporterId,
        public readonly string $targetType,
        public readonly Uuid $targetId,
        public readonly string $reason,
    ) {}
}

