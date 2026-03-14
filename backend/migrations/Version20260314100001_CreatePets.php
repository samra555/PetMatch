<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100001_CreatePets extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE pets (
                id          UUID         PRIMARY KEY DEFAULT uuid_generate_v4(),
                owner_id    UUID         NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                name        VARCHAR(255) NOT NULL,
                species     VARCHAR(50)  NOT NULL,
                breed       VARCHAR(255) NOT NULL,
                gender      VARCHAR(10)  NOT NULL,
                age_months  INT          NOT NULL DEFAULT 0,
                description TEXT,
                created_at  TIMESTAMP    NOT NULL DEFAULT NOW(),
                updated_at  TIMESTAMP    NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_pets_owner_id ON pets (owner_id)');
        $this->addSql('CREATE INDEX idx_pets_species   ON pets (species)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pets');
    }
}

