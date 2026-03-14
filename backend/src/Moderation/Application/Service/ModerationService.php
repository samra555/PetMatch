<?php

declare(strict_types=1);

namespace App\Moderation\Application\Service;

use App\Moderation\Domain\Repository\ReportRepositoryInterface;

final class ModerationService
{
    public function __construct(private readonly ReportRepositoryInterface $reportRepository) {}

    public function getPendingReports(int $page = 1, int $perPage = 20): array
    {
        return $this->reportRepository->findAll($page, $perPage);
    }
}

