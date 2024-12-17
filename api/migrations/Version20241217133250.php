<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241217133250 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Vertex table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA IF NOT EXISTS main');

        $this->addSql('CREATE TABLE main.vertex (
            id SERIAL NOT NULL,
            x INT NOT NULL,
            y INT NOT NULL,
            PRIMARY KEY(id)
        )');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE IF EXISTS main.vertex');
        $this->addSql('DROP SCHEMA main CASCADE');
    }
}
