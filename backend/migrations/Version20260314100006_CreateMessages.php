<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260314100006_CreateMessages extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE messages (
                id               UUID      PRIMARY KEY DEFAULT uuid_generate_v4(),
                conversation_id  UUID      NOT NULL REFERENCES conversations(id) ON DELETE CASCADE,
                sender_id        UUID      NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                content          TEXT      NOT NULL,
                is_read          BOOLEAN   NOT NULL DEFAULT FALSE,
                sent_at          TIMESTAMP NOT NULL DEFAULT NOW()
            )
        ');
        $this->addSql('CREATE INDEX idx_messages_conversation_id ON messages (conversation_id)');
        $this->addSql('CREATE INDEX idx_messages_sent_at         ON messages (sent_at DESC)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE messages');
    }
}

