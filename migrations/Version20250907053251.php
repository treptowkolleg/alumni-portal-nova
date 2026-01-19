<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250907053251 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alumni_profile_status_update (alumni_profile_id INT NOT NULL, status_update_id INT NOT NULL, INDEX IDX_E1F2546328EB7BB1 (alumni_profile_id), INDEX IDX_E1F254635D036AF0 (status_update_id), PRIMARY KEY(alumni_profile_id, status_update_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE alumni_profile_status_update ADD CONSTRAINT FK_E1F2546328EB7BB1 FOREIGN KEY (alumni_profile_id) REFERENCES alumni_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_status_update ADD CONSTRAINT FK_E1F254635D036AF0 FOREIGN KEY (status_update_id) REFERENCES status_update (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alumni_profile_status_update DROP FOREIGN KEY FK_E1F2546328EB7BB1');
        $this->addSql('ALTER TABLE alumni_profile_status_update DROP FOREIGN KEY FK_E1F254635D036AF0');
        $this->addSql('DROP TABLE alumni_profile_status_update');
    }
}
