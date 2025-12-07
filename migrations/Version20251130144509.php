<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130144509 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F798054584665A');
        $this->addSql('DROP INDEX IDX_56F798054584665A ON stocks');
        $this->addSql('ALTER TABLE stocks ADD category_id INT DEFAULT NULL, ADD stocks VARCHAR(255) NOT NULL, DROP product_id');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F7980512469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('CREATE INDEX IDX_56F7980512469DE2 ON stocks (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F7980512469DE2');
        $this->addSql('DROP INDEX IDX_56F7980512469DE2 ON stocks');
        $this->addSql('ALTER TABLE stocks ADD product_id INT NOT NULL, DROP category_id, DROP stocks');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F798054584665A FOREIGN KEY (product_id) REFERENCES product (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_56F798054584665A ON stocks (product_id)');
    }
}
