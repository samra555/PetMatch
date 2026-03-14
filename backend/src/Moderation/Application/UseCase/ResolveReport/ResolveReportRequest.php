<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\ResolveReport;

use App\Shared\Domain\ValueObject\Uuid;

final class ResolveReportRequest
{
    public function __construct(
        public readonly Uuid $reportId,
        public readonly string $resolution,
    ) {}
}

