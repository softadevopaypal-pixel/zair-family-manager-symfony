<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228193852 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE hizb_quran (id INT AUTO_INCREMENT NOT NULL, number_hizb INT NOT NULL, family_id INT DEFAULT NULL, INDEX IDX_14D142EDC35E566A (family_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hizb_quran ADD CONSTRAINT FK_14D142EDC35E566A FOREIGN KEY (family_id) REFERENCES family (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hizb_quran DROP FOREIGN KEY FK_14D142EDC35E566A');
        $this->addSql('DROP TABLE hizb_quran');
    }
}
