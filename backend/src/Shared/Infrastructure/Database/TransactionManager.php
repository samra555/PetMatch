<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Database;

use Doctrine\DBAL\Connection;

final class TransactionManager
{
    public function __construct(private readonly Connection $connection) {}

    public function run(callable $callback): mixed
    {
        return $this->connection->transactional($callback);
    }
}

