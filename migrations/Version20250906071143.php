<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250906071143 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE status_comment ADD status_update_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE status_comment ADD CONSTRAINT FK_9CA425E95D036AF0 FOREIGN KEY (status_update_id) REFERENCES status_update (id)');
        $this->addSql('CREATE INDEX IDX_9CA425E95D036AF0 ON status_comment (status_update_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE status_comment DROP FOREIGN KEY FK_9CA425E95D036AF0');
        $this->addSql('DROP INDEX IDX_9CA425E95D036AF0 ON status_comment');
        $this->addSql('ALTER TABLE status_comment DROP status_update_id');
    }
}
