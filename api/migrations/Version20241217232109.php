<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241217232109 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Room entity and create OneToMany/ManyToOne relationship with Surface';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs

        $this->addSql('CREATE TABLE main.room (
            id SERIAL NOT NULL, 
            name VARCHAR(255) NOT NULL, 
            PRIMARY KEY(id)
        )');

        $this->addSql('ALTER TABLE main.surface ADD room_id INT NOT NULL');

        $this->addSql('ALTER TABLE main.surface ADD CONSTRAINT FK_4FACA76154177093 FOREIGN KEY (room_id) REFERENCES main.room (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

        $this->addSql('ALTER TABLE main.surface DROP CONSTRAINT FK_4FACA76154177093');

        $this->addSql('ALTER TABLE main.surface DROP room_id');

        $this->addSql('DROP TABLE main.room');
    }
}
