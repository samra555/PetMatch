<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100000_CreateUsers extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('CREATE EXTENSION IF NOT EXISTS "uuid-ossp"');
        $this->addSql('
            CREATE TABLE users (
                id            UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
                email         VARCHAR(255) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                name          VARCHAR(255) NOT NULL,
                avatar_url    VARCHAR(500),
                latitude      DOUBLE PRECISION,
                longitude     DOUBLE PRECISION,
                role          VARCHAR(50)  NOT NULL DEFAULT \'ROLE_USER\',
                created_at    TIMESTAMP    NOT NULL DEFAULT NOW(),
                updated_at    TIMESTAMP    NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_users_email ON users (email)');
        $this->addSql('
            CREATE TABLE refresh_tokens (
                id         UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
                user_id    UUID         NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                token      VARCHAR(255) NOT NULL UNIQUE,
                expires_at TIMESTAMP    NOT NULL,
                created_at TIMESTAMP    NOT NULL DEFAULT NOW()
            )
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE users');
    }
}

