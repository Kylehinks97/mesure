<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241223183629 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add User table and it\'s relation to Project';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE "main"."user" (
            id SERIAL NOT NULL,
            email VARCHAR(180) NOT NULL,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            PRIMARY KEY(id)
        )');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "main"."user" (email)');
        $this->addSql('CREATE TABLE main.user_project (user_id INT NOT NULL, project_id INT NOT NULL, PRIMARY KEY(user_id, project_id))');
        $this->addSql('ALTER TABLE main.user_project ADD CONSTRAINT FK_964DE5CA76ED395 FOREIGN KEY (user_id) REFERENCES "main"."user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE main.user_project ADD CONSTRAINT FK_964DE5C166D1F9C FOREIGN KEY (project_id) REFERENCES main.project (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE main.user_project DROP CONSTRAINT FK_964DE5CA76ED395');
        $this->addSql('ALTER TABLE main.user_project DROP CONSTRAINT FK_964DE5C166D1F9C');
        $this->addSql('DROP TABLE "main"."user"');
        $this->addSql('DROP TABLE main.user_project');
    }
}
