<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100007_CreateNotifications extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE notifications (
                id         UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                user_id    UUID      NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                type       VARCHAR(50)  NOT NULL,
                message    TEXT         NOT NULL,
                payload    JSONB        NOT NULL DEFAULT \'{}\'::JSONB,
                is_read    BOOLEAN      NOT NULL DEFAULT FALSE,
                created_at TIMESTAMP    NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_notifications_user_id    ON notifications (user_id)');
        $this->addSql('CREATE INDEX idx_notifications_created_at ON notifications (created_at DESC)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE notifications');
    }
}

