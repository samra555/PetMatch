<?php

declare(strict_types=1);

namespace App\Tests\Integration\Pet\Repository;

use App\Pet\Infrastructure\Repository\DbalPetRepository;
use Doctrine\DBAL\DriverManager;
use PHPUnit\Framework\TestCase;

final class DbalPetRepositoryTest extends TestCase
{
    public function testFindByIdReturnsNullWhenNotFound(): void
    {
        // Integration test requires real DB — skip in unit CI
        $this->markTestSkipped('Requires database connection');
    }
}

