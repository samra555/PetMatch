<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100003_CreateMatches extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE matches (
                id         UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                pet_id_1   UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                pet_id_2   UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                matched_at TIMESTAMP NOT NULL DEFAULT NOW(),
                UNIQUE (pet_id_1, pet_id_2)
            )
        ');
        $this->addSql('CREATE INDEX idx_matches_pet_id_1 ON matches (pet_id_1)');
        $this->addSql('CREATE INDEX idx_matches_pet_id_2 ON matches (pet_id_2)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE matches');
    }
}

