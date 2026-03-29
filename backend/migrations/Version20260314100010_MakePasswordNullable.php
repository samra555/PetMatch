<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100010_MakePasswordNullable extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE users ALTER COLUMN password_hash DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE users SET password_hash = '' WHERE password_hash IS NULL");
        $this->addSql('ALTER TABLE users ALTER COLUMN password_hash SET NOT NULL');
    }
}

