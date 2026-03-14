<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\ListReports;

use App\Moderation\Domain\Repository\ReportRepositoryInterface;

final class ListReportsUseCase
{
    public function __construct(private readonly ReportRepositoryInterface $reportRepository) {}

    public function __invoke(ListReportsRequest $request): ListReportsResponse
    {
        $reports = $this->reportRepository->findAll($request->page, $request->perPage);
        return new ListReportsResponse($reports);
    }
}

