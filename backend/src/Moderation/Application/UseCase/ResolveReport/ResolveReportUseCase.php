<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\ResolveReport;

use App\Moderation\Domain\Repository\ReportRepositoryInterface;
use App\Shared\Domain\Exception\NotFoundException;

final class ResolveReportUseCase
{
    public function __construct(private readonly ReportRepositoryInterface $reportRepository) {}

    public function __invoke(ResolveReportRequest $request): void
    {
        $report = $this->reportRepository->findById($request->reportId);
        if ($report === null) {
            throw new NotFoundException('Report', (string)$request->reportId);
        }
        $report->resolve($request->resolution);
        $this->reportRepository->update($report);
    }
}

