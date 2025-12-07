<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130042350 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE transaction_report (id INT AUTO_INCREMENT NOT NULL, stock_id INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, action_type VARCHAR(255) NOT NULL, quantity INT NOT NULL, transaction_date DATETIME NOT NULL, notes LONGTEXT DEFAULT NULL, changed_by VARCHAR(255) DEFAULT NULL, INDEX IDX_B25205C4DCD6110 (stock_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE transaction_report ADD CONSTRAINT FK_B25205C4DCD6110 FOREIGN KEY (stock_id) REFERENCES stocks (id)');
        $this->addSql('DROP TABLE products');
        $this->addSql('ALTER TABLE product DROP FOREIGN KEY FK_D34A04ADFACB6020');
        $this->addSql('DROP INDEX IDX_D34A04ADFACB6020 ON product');
        $this->addSql('ALTER TABLE product DROP stocks_id');
        $this->addSql('ALTER TABLE stocks ADD category_id INT DEFAULT NULL, CHANGE quantity quantity INT NOT NULL');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F7980512469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('CREATE INDEX IDX_56F7980512469DE2 ON stocks (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE products (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE transaction_report DROP FOREIGN KEY FK_B25205C4DCD6110');
        $this->addSql('DROP TABLE transaction_report');
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F7980512469DE2');
        $this->addSql('DROP INDEX IDX_56F7980512469DE2 ON stocks');
        $this->addSql('ALTER TABLE stocks DROP category_id, CHANGE quantity quantity INT DEFAULT 0');
        $this->addSql('ALTER TABLE product ADD stocks_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE product ADD CONSTRAINT FK_D34A04ADFACB6020 FOREIGN KEY (stocks_id) REFERENCES stocks (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_D34A04ADFACB6020 ON product (stocks_id)');
    }
}
