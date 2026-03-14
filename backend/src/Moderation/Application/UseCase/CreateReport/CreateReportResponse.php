<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\CreateReport;

use App\Moderation\Domain\Entity\Report;

final class CreateReportResponse
{
    public function __construct(private readonly Report $report) {}

    public function toArray(): array
    {
        return ['id' => (string)$this->report->getId(), 'status' => $this->report->getStatus()];
    }
}

