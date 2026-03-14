<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100005_CreateConversations extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE conversations (
                id         UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                match_id   UUID      NOT NULL REFERENCES matches(id) ON DELETE CASCADE,
                pet_id_1   UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                pet_id_2   UUID      NOT NULL REFERENCES pets(id) ON DELETE CASCADE,
                created_at TIMESTAMP NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_conversations_match_id ON conversations (match_id)');
        $this->addSql('CREATE INDEX idx_conversations_pet_id_1 ON conversations (pet_id_1)');
        $this->addSql('CREATE INDEX idx_conversations_pet_id_2 ON conversations (pet_id_2)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE conversations');
    }
}

