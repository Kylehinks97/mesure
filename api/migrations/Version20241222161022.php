<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241222161022 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Site and it\'s relation to Building';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE main.site (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE main.building ADD site_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.building ADD CONSTRAINT FK_DF95A737F6BD1646 FOREIGN KEY (site_id) REFERENCES main.site (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE main.building DROP CONSTRAINT FK_DF95A737F6BD1646');
        $this->addSql('DROP TABLE main.site');
        $this->addSql('ALTER TABLE main.building DROP site_id');
    }
}
