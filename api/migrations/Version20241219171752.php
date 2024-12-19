<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241219171752 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Story table and it\'s relation to Room';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE main.story (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE main.room ADD story_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.room ADD CONSTRAINT FK_569EAA86AA5D4036 FOREIGN KEY (story_id) REFERENCES main.story (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE main.room DROP CONSTRAINT FK_569EAA86AA5D4036');
        $this->addSql('DROP TABLE main.story');
        $this->addSql('ALTER TABLE main.room DROP story_id');
    }
}
