<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250903185048 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE geo_location (id INT AUTO_INCREMENT NOT NULL, plz VARCHAR(5) NOT NULL, state VARCHAR(255) NOT NULL, county VARCHAR(255) NOT NULL, geo2d VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_B027FE6AD2280DCB (plz), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE school ADD location_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE school ADD CONSTRAINT FK_F99EDABB64D218E FOREIGN KEY (location_id) REFERENCES geo_location (id)');
        $this->addSql('CREATE INDEX IDX_F99EDABB64D218E ON school (location_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE school DROP FOREIGN KEY FK_F99EDABB64D218E');
        $this->addSql('DROP TABLE geo_location');
        $this->addSql('DROP INDEX IDX_F99EDABB64D218E ON school');
        $this->addSql('ALTER TABLE school DROP location_id');
    }
}
