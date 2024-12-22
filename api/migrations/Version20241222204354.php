<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241222204354 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Project table and it\'s relation to Site';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE main.project (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE main.site ADD project_id INT NOT NULL');
        $this->addSql('ALTER TABLE main.site ADD CONSTRAINT FK_4D42F2F9166D1F9C FOREIGN KEY (project_id) REFERENCES main.project (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE main.site DROP CONSTRAINT FK_4D42F2F9166D1F9C');
        $this->addSql('DROP TABLE main.project');
        $this->addSql('ALTER TABLE main.site DROP project_id');
    }
}
