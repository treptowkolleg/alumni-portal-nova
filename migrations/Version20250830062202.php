<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250830062202 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE school ADD title VARCHAR(255) NOT NULL, ADD slug VARCHAR(128) NOT NULL, ADD city VARCHAR(255) DEFAULT NULL, ADD district VARCHAR(255) DEFAULT NULL, ADD sub_district VARCHAR(255) DEFAULT NULL, ADD plz VARCHAR(5) DEFAULT NULL, ADD street VARCHAR(255) DEFAULT NULL, ADD bsn VARCHAR(255) DEFAULT NULL, ADD url VARCHAR(255) DEFAULT NULL, ADD lat VARCHAR(255) DEFAULT NULL, ADD lon VARCHAR(255) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F99EDABB989D9B62 ON school (slug)');
        $this->addSql('ALTER TABLE university ADD title VARCHAR(255) NOT NULL, ADD short_title VARCHAR(255) DEFAULT NULL, ADD slug VARCHAR(128) NOT NULL, ADD county VARCHAR(100) NOT NULL, ADD city VARCHAR(255) NOT NULL, ADD plz VARCHAR(5) NOT NULL, ADD street VARCHAR(255) NOT NULL, ADD website VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A07A85EC989D9B62 ON university (slug)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_F99EDABB989D9B62 ON school');
        $this->addSql('ALTER TABLE school DROP title, DROP slug, DROP city, DROP district, DROP sub_district, DROP plz, DROP street, DROP bsn, DROP url, DROP lat, DROP lon');
        $this->addSql('DROP INDEX UNIQ_A07A85EC989D9B62 ON university');
        $this->addSql('ALTER TABLE university DROP title, DROP short_title, DROP slug, DROP county, DROP city, DROP plz, DROP street, DROP website');
    }
}
