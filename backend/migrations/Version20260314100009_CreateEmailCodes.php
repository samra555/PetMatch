<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100009_CreateEmailCodes extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE auth_email_codes (
                id         UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
                email      VARCHAR(255)  NOT NULL,
                code       VARCHAR(6)    NOT NULL,
                purpose    VARCHAR(20)   NOT NULL,
                attempts   INT           NOT NULL DEFAULT 0,
                max_attempts INT         NOT NULL DEFAULT 5,
                used       BOOLEAN       NOT NULL DEFAULT FALSE,
                expires_at TIMESTAMP     NOT NULL,
                created_at TIMESTAMP     NOT NULL DEFAULT NOW()
            )
        ');

        $this->addSql('CREATE INDEX idx_email_codes_email_purpose ON auth_email_codes (email, purpose, used, expires_at)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE auth_email_codes');
    }
}

