<?php

declare(strict_types=1);

namespace App\Moderation\Application\UseCase\ListReports;

final class ListReportsRequest
{
    public function __construct(public readonly int $page = 1, public readonly int $perPage = 20) {}
}

