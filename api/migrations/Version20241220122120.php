<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241220122120 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Building and it\'s relation to Story';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE main.building (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE main.story ADD building_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.story ADD CONSTRAINT FK_8874691A4D2A7E12 FOREIGN KEY (building_id) REFERENCES main.building (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE main.story DROP CONSTRAINT FK_8874691A4D2A7E12');
        $this->addSql('DROP TABLE main.building');
        $this->addSql('ALTER TABLE main.story DROP building_id');
    }
}
