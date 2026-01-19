<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250910064809 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_BA5AE01DEA750E8 ON blog_post');
        $this->addSql('ALTER TABLE event ADD slug VARCHAR(255) NOT NULL, ADD valid_from DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD valid_through DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD start_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD end_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD price DOUBLE PRECISION NOT NULL, ADD currency VARCHAR(255) NOT NULL, ADD ticket_url VARCHAR(255) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_3BAE0AA7989D9B62 ON event (slug)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BA5AE01DEA750E8 ON blog_post (label)');
        $this->addSql('DROP INDEX UNIQ_3BAE0AA7989D9B62 ON event');
        $this->addSql('ALTER TABLE event DROP slug, DROP valid_from, DROP valid_through, DROP start_date, DROP end_date, DROP price, DROP currency, DROP ticket_url');
    }
}
