<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251122134902 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE idea_category (idea_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_7C65DC785B6FEF7D (idea_id), INDEX IDX_7C65DC7812469DE2 (category_id), PRIMARY KEY (idea_id, category_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE idea_category ADD CONSTRAINT FK_7C65DC785B6FEF7D FOREIGN KEY (idea_id) REFERENCES idea (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE idea_category ADD CONSTRAINT FK_7C65DC7812469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE category DROP FOREIGN KEY `FK_64C19C15B6FEF7D`');
        $this->addSql('DROP INDEX IDX_64C19C15B6FEF7D ON category');
        $this->addSql('ALTER TABLE category DROP idea_id');
        $this->addSql('ALTER TABLE idea DROP FOREIGN KEY `FK_A8BCA4512469DE2`');
        $this->addSql('DROP INDEX IDX_A8BCA4512469DE2 ON idea');
        $this->addSql('ALTER TABLE idea DROP category_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE idea_category DROP FOREIGN KEY FK_7C65DC785B6FEF7D');
        $this->addSql('ALTER TABLE idea_category DROP FOREIGN KEY FK_7C65DC7812469DE2');
        $this->addSql('DROP TABLE idea_category');
        $this->addSql('ALTER TABLE category ADD idea_id INT NOT NULL');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT `FK_64C19C15B6FEF7D` FOREIGN KEY (idea_id) REFERENCES idea (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_64C19C15B6FEF7D ON category (idea_id)');
        $this->addSql('ALTER TABLE idea ADD category_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE idea ADD CONSTRAINT `FK_A8BCA4512469DE2` FOREIGN KEY (category_id) REFERENCES category (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_A8BCA4512469DE2 ON idea (category_id)');
    }
}
