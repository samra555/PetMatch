<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100008_CreateReports extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE reports (
                id           UUID         PRIMARY KEY DEFAULT uuid_generate_v4(),
                reporter_id  UUID         NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                target_type  VARCHAR(50)  NOT NULL,
                target_id    UUID         NOT NULL,
                reason       TEXT         NOT NULL,
                status       VARCHAR(50)  NOT NULL DEFAULT \'pending\',
                created_at   TIMESTAMP    NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_reports_status ON reports (status)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE reports');
    }
}

