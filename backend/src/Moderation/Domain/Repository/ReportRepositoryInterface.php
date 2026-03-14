<?php

declare(strict_types=1);

namespace App\Moderation\Domain\Repository;

use App\Moderation\Domain\Entity\Report;
use App\Shared\Domain\ValueObject\Uuid;

interface ReportRepositoryInterface
{
    public function findById(Uuid $id): ?Report;
    public function findAll(int $page, int $perPage): array;
    public function save(Report $report): void;
    public function update(Report $report): void;
}

