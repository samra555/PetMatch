<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100004_CreateSwipes extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE swipes (
                id             UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                swiper_id      UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                target_pet_id  UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                liked          BOOLEAN   NOT NULL DEFAULT FALSE,
                swiped_at      TIMESTAMP NOT NULL DEFAULT NOW(),
                UNIQUE (swiper_id, target_pet_id)
            )
        ');
        $this->addSql('CREATE INDEX idx_swipes_swiper_id ON swipes (swiper_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE swipes');
    }
}

