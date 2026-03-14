<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\CreateReport;

use App\Moderation\Domain\Entity\Report;
use App\Moderation\Domain\Repository\ReportRepositoryInterface;

final class CreateReportUseCase
{
    public function __construct(private readonly ReportRepositoryInterface $reportRepository) {}

    public function __invoke(CreateReportRequest $request): CreateReportResponse
    {
        $report = Report::create($request->reporterId, $request->targetType, $request->targetId, $request->reason);
        $this->reportRepository->save($report);
        return new CreateReportResponse($report);
    }
}

