<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250829063253 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alumni_profile (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, school_id INT DEFAULT NULL, university_id INT DEFAULT NULL, nickname VARCHAR(16) DEFAULT NULL, in_year INT NOT NULL, out_year INT DEFAULT NULL, network_state VARCHAR(32) NOT NULL, type VARCHAR(32) NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_DC5ACEC1A76ED395 (user_id), INDEX IDX_DC5ACEC1C32A47EE (school_id), INDEX IDX_DC5ACEC1309D1878 (university_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE alumni_profile_alumni_profile (alumni_profile_source INT NOT NULL, alumni_profile_target INT NOT NULL, INDEX IDX_5E96A7C9F910A240 (alumni_profile_source), INDEX IDX_5E96A7C9E0F5F2CF (alumni_profile_target), PRIMARY KEY(alumni_profile_source, alumni_profile_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE alumni_profile_favorite_subject (alumni_profile_id INT NOT NULL, school_subject_id INT NOT NULL, INDEX IDX_5A2D412C28EB7BB1 (alumni_profile_id), INDEX IDX_5A2D412CB79F5C75 (school_subject_id), PRIMARY KEY(alumni_profile_id, school_subject_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE alumni_profile_advanced_course (alumni_profile_id INT NOT NULL, school_subject_id INT NOT NULL, INDEX IDX_163E651828EB7BB1 (alumni_profile_id), INDEX IDX_163E6518B79F5C75 (school_subject_id), PRIMARY KEY(alumni_profile_id, school_subject_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE school (id INT AUTO_INCREMENT NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE school_subject (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_69E10CE2EA750E8 (label), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE university (id INT AUTO_INCREMENT NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, slug VARCHAR(128) NOT NULL, firstname VARCHAR(32) NOT NULL, lastname VARCHAR(32) NOT NULL, display_name VARCHAR(16) NOT NULL, email VARCHAR(180) NOT NULL, is_verified TINYINT(1) NOT NULL, is_active TINYINT(1) NOT NULL, is_blocked TINYINT(1) NOT NULL, is_deleted TINYINT(1) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_8D93D649989D9B62 (slug), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_image (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', image_name VARCHAR(255) DEFAULT NULL, image_original_name VARCHAR(255) DEFAULT NULL, image_mime_type VARCHAR(255) DEFAULT NULL, image_size INT DEFAULT NULL, image_dimensions LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:simple_array)\', INDEX IDX_27FFFF07A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE alumni_profile ADD CONSTRAINT FK_DC5ACEC1A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE alumni_profile ADD CONSTRAINT FK_DC5ACEC1C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)');
        $this->addSql('ALTER TABLE alumni_profile ADD CONSTRAINT FK_DC5ACEC1309D1878 FOREIGN KEY (university_id) REFERENCES university (id)');
        $this->addSql('ALTER TABLE alumni_profile_alumni_profile ADD CONSTRAINT FK_5E96A7C9F910A240 FOREIGN KEY (alumni_profile_source) REFERENCES alumni_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_alumni_profile ADD CONSTRAINT FK_5E96A7C9E0F5F2CF FOREIGN KEY (alumni_profile_target) REFERENCES alumni_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_favorite_subject ADD CONSTRAINT FK_5A2D412C28EB7BB1 FOREIGN KEY (alumni_profile_id) REFERENCES alumni_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_favorite_subject ADD CONSTRAINT FK_5A2D412CB79F5C75 FOREIGN KEY (school_subject_id) REFERENCES school_subject (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_advanced_course ADD CONSTRAINT FK_163E651828EB7BB1 FOREIGN KEY (alumni_profile_id) REFERENCES alumni_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alumni_profile_advanced_course ADD CONSTRAINT FK_163E6518B79F5C75 FOREIGN KEY (school_subject_id) REFERENCES school_subject (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_image ADD CONSTRAINT FK_27FFFF07A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alumni_profile DROP FOREIGN KEY FK_DC5ACEC1A76ED395');
        $this->addSql('ALTER TABLE alumni_profile DROP FOREIGN KEY FK_DC5ACEC1C32A47EE');
        $this->addSql('ALTER TABLE alumni_profile DROP FOREIGN KEY FK_DC5ACEC1309D1878');
        $this->addSql('ALTER TABLE alumni_profile_alumni_profile DROP FOREIGN KEY FK_5E96A7C9F910A240');
        $this->addSql('ALTER TABLE alumni_profile_alumni_profile DROP FOREIGN KEY FK_5E96A7C9E0F5F2CF');
        $this->addSql('ALTER TABLE alumni_profile_favorite_subject DROP FOREIGN KEY FK_5A2D412C28EB7BB1');
        $this->addSql('ALTER TABLE alumni_profile_favorite_subject DROP FOREIGN KEY FK_5A2D412CB79F5C75');
        $this->addSql('ALTER TABLE alumni_profile_advanced_course DROP FOREIGN KEY FK_163E651828EB7BB1');
        $this->addSql('ALTER TABLE alumni_profile_advanced_course DROP FOREIGN KEY FK_163E6518B79F5C75');
        $this->addSql('ALTER TABLE user_image DROP FOREIGN KEY FK_27FFFF07A76ED395');
        $this->addSql('DROP TABLE alumni_profile');
        $this->addSql('DROP TABLE alumni_profile_alumni_profile');
        $this->addSql('DROP TABLE alumni_profile_favorite_subject');
        $this->addSql('DROP TABLE alumni_profile_advanced_course');
        $this->addSql('DROP TABLE school');
        $this->addSql('DROP TABLE school_subject');
        $this->addSql('DROP TABLE university');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE user_image');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
