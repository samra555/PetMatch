<?php

declare(strict_types=1);

namespace App\Moderation\Infrastructure\Repository;

use App\Moderation\Domain\Entity\Report;
use App\Moderation\Domain\Repository\ReportRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Doctrine\DBAL\Connection;

final class DbalReportRepository implements ReportRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findById(Uuid $id): ?Report
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM reports WHERE id = :id', ['id' => (string)$id]);
        return $row ? $this->hydrate($row) : null;
    }

    public function findAll(int $page, int $perPage): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT * FROM reports ORDER BY created_at DESC LIMIT :l OFFSET :o',
            ['l' => $perPage, 'o' => ($page - 1) * $perPage]
        );
        return array_map($this->hydrate(...), $rows);
    }

    public function save(Report $report): void
    {
        $this->connection->insert('reports', [
            'id'          => (string)$report->getId(),
            'reporter_id' => (string)$report->getReporterId(),
            'target_type' => $report->getTargetType(),
            'target_id'   => (string)$report->getTargetId(),
            'reason'      => $report->getReason(),
            'status'      => $report->getStatus(),
            'created_at'  => $report->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Report $report): void
    {
        $this->connection->update('reports', ['status' => $report->getStatus()], ['id' => (string)$report->getId()]);
    }

    private function hydrate(array $row): Report
    {
        return Report::create(
            Uuid::fromString($row['reporter_id']),
            $row['target_type'],
            Uuid::fromString($row['target_id']),
            $row['reason']
        );
    }
}

