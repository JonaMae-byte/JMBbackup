<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251013043907 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product ADD stocks_id INT DEFAULT NULL, CHANGE category_id category_id INT NOT NULL');
        $this->addSql('ALTER TABLE product ADD CONSTRAINT FK_D34A04ADFACB6020 FOREIGN KEY (stocks_id) REFERENCES stocks (id)');
        $this->addSql('CREATE INDEX IDX_D34A04ADFACB6020 ON product (stocks_id)');
        $this->addSql('ALTER TABLE products DROP FOREIGN KEY FK_B3BA5A5AFACB6020');
        $this->addSql('DROP INDEX UNIQ_B3BA5A5AFACB6020 ON products');
        $this->addSql('ALTER TABLE products DROP stocks_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE products ADD stocks_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE products ADD CONSTRAINT FK_B3BA5A5AFACB6020 FOREIGN KEY (stocks_id) REFERENCES stocks (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B3BA5A5AFACB6020 ON products (stocks_id)');
        $this->addSql('ALTER TABLE product DROP FOREIGN KEY FK_D34A04ADFACB6020');
        $this->addSql('DROP INDEX IDX_D34A04ADFACB6020 ON product');
        $this->addSql('ALTER TABLE product DROP stocks_id, CHANGE category_id category_id INT DEFAULT NULL');
    }
}
