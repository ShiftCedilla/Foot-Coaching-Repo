<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260505095044 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE listing_inventory_item (listing_id INT NOT NULL, inventory_item_id INT NOT NULL, INDEX IDX_9070538CD4619D1A (listing_id), INDEX IDX_9070538C536BF4A2 (inventory_item_id), PRIMARY KEY (listing_id, inventory_item_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE listing_inventory_item ADD CONSTRAINT FK_9070538CD4619D1A FOREIGN KEY (listing_id) REFERENCES listing (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE listing_inventory_item ADD CONSTRAINT FK_9070538C536BF4A2 FOREIGN KEY (inventory_item_id) REFERENCES inventory_item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE inventory DROP FOREIGN KEY `FK_B12D4A36D4619D1A`');
        $this->addSql('DROP INDEX IDX_B12D4A36D4619D1A ON inventory');
        $this->addSql('ALTER TABLE inventory DROP listing_id');
        $this->addSql('ALTER TABLE listing DROP FOREIGN KEY `FK_CB0048D4536BF4A2`');
        $this->addSql('DROP INDEX IDX_CB0048D4536BF4A2 ON listing');
        $this->addSql('ALTER TABLE listing ADD inventory_id INT DEFAULT NULL, DROP inventory_item_id');
        $this->addSql('ALTER TABLE listing ADD CONSTRAINT FK_CB0048D49EEA759 FOREIGN KEY (inventory_id) REFERENCES inventory (id)');
        $this->addSql('CREATE INDEX IDX_CB0048D49EEA759 ON listing (inventory_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE listing_inventory_item DROP FOREIGN KEY FK_9070538CD4619D1A');
        $this->addSql('ALTER TABLE listing_inventory_item DROP FOREIGN KEY FK_9070538C536BF4A2');
        $this->addSql('DROP TABLE listing_inventory_item');
        $this->addSql('ALTER TABLE inventory ADD listing_id INT NOT NULL');
        $this->addSql('ALTER TABLE inventory ADD CONSTRAINT `FK_B12D4A36D4619D1A` FOREIGN KEY (listing_id) REFERENCES listing (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B12D4A36D4619D1A ON inventory (listing_id)');
        $this->addSql('ALTER TABLE listing DROP FOREIGN KEY FK_CB0048D49EEA759');
        $this->addSql('DROP INDEX IDX_CB0048D49EEA759 ON listing');
        $this->addSql('ALTER TABLE listing ADD inventory_item_id INT NOT NULL, DROP inventory_id');
        $this->addSql('ALTER TABLE listing ADD CONSTRAINT `FK_CB0048D4536BF4A2` FOREIGN KEY (inventory_item_id) REFERENCES inventory_item (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_CB0048D4536BF4A2 ON listing (inventory_item_id)');
    }
}
