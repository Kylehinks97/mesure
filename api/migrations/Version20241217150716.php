<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241217150716 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Surface table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE main.surface (
            id SERIAL NOT NULL, 
            name VARCHAR(255) NOT NULL, 
            PRIMARY KEY(id)
        )');

        $this->addSql('ALTER TABLE main.vertex ADD surface_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.vertex ADD CONSTRAINT FK_E9F17935CA11F534
            FOREIGN KEY (surface_id)
            REFERENCES main.surface (id)
            NOT DEFERRABLE INITIALLY IMMEDIATE
        ');

        $this->addSql('ALTER TABLE main.edge ADD surface_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.edge ADD CONSTRAINT FK_7506D366CA11F534
            FOREIGN KEY (surface_id)
            REFERENCES main.surface (id)
            NOT DEFERRABLE INITIALLY IMMEDIATE
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE main.vertex DROP CONSTRAINT FK_E9F17935CA11F534');
        $this->addSql('ALTER TABLE main.vertex DROP COLUMN surface_id');

        $this->addSql('ALTER TABLE main.edge DROP CONSTRAINT FK_7506D366CA11F534');
        $this->addSql('ALTER TABLE main.edge DROP COLUMN surface_id');

        $this->addSql('DROP TABLE main.surface');
    }
}
