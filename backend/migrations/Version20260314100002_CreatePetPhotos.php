<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100002_CreatePetPhotos extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE pet_photos (
                id         UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                pet_id     UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                url        TEXT      NOT NULL,
                sort_order INT       NOT NULL DEFAULT 0,
                created_at TIMESTAMP NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_pet_photos_pet_id ON pet_photos (pet_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pet_photos');
    }
}

