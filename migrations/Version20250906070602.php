<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250906070602 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE report_reason (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_124B5D93EA750E8 (label), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE status_comment (id INT AUTO_INCREMENT NOT NULL, parent_id INT DEFAULT NULL, alumni_profile_id INT DEFAULT NULL, label VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_9CA425E9727ACA70 (parent_id), INDEX IDX_9CA425E928EB7BB1 (alumni_profile_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE status_comment_report (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE status_update (id INT AUTO_INCREMENT NOT NULL, alumni_profile_id INT DEFAULT NULL, label VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_256F9D3528EB7BB1 (alumni_profile_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE status_update_report (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE status_comment ADD CONSTRAINT FK_9CA425E9727ACA70 FOREIGN KEY (parent_id) REFERENCES status_comment (id)');
        $this->addSql('ALTER TABLE status_comment ADD CONSTRAINT FK_9CA425E928EB7BB1 FOREIGN KEY (alumni_profile_id) REFERENCES alumni_profile (id)');
        $this->addSql('ALTER TABLE status_update ADD CONSTRAINT FK_256F9D3528EB7BB1 FOREIGN KEY (alumni_profile_id) REFERENCES alumni_profile (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE status_comment DROP FOREIGN KEY FK_9CA425E9727ACA70');
        $this->addSql('ALTER TABLE status_comment DROP FOREIGN KEY FK_9CA425E928EB7BB1');
        $this->addSql('ALTER TABLE status_update DROP FOREIGN KEY FK_256F9D3528EB7BB1');
        $this->addSql('DROP TABLE report_reason');
        $this->addSql('DROP TABLE status_comment');
        $this->addSql('DROP TABLE status_comment_report');
        $this->addSql('DROP TABLE status_update');
        $this->addSql('DROP TABLE status_update_report');
    }
}
