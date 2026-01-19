<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250908160900 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE event_unit_event_organizer (event_unit_id INT NOT NULL, event_organizer_id INT NOT NULL, INDEX IDX_12AB794A7DEAD9A2 (event_unit_id), INDEX IDX_12AB794A6A7F4729 (event_organizer_id), PRIMARY KEY(event_unit_id, event_organizer_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE event_unit_event_organizer ADD CONSTRAINT FK_12AB794A7DEAD9A2 FOREIGN KEY (event_unit_id) REFERENCES event_unit (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE event_unit_event_organizer ADD CONSTRAINT FK_12AB794A6A7F4729 FOREIGN KEY (event_organizer_id) REFERENCES event_organizer (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event_unit_event_organizer DROP FOREIGN KEY FK_12AB794A7DEAD9A2');
        $this->addSql('ALTER TABLE event_unit_event_organizer DROP FOREIGN KEY FK_12AB794A6A7F4729');
        $this->addSql('DROP TABLE event_unit_event_organizer');
    }
}
