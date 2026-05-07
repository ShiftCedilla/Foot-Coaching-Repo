<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260504091638 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE attendance (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(50) NOT NULL, player_id INT NOT NULL, event_id INT NOT NULL, INDEX IDX_6DE30D9199E6F5DF (player_id), INDEX IDX_6DE30D9171F7E88B (event_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE card (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(20) NOT NULL, reason VARCHAR(255) DEFAULT NULL, minute INT DEFAULT NULL, match_stat_id INT NOT NULL, INDEX IDX_161498D37EF67064 (match_stat_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE evaluation (id INT AUTO_INCREMENT NOT NULL, score INT NOT NULL, comment LONGTEXT DEFAULT NULL, date DATE NOT NULL, player_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_1323A57599E6F5DF (player_id), INDEX IDX_1323A575A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, type VARCHAR(50) NOT NULL, date_start DATETIME NOT NULL, date_end DATETIME DEFAULT NULL, location VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, team_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_3BAE0AA7296CD8AE (team_id), INDEX IDX_3BAE0AA7A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE formation (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, `schema` VARCHAR(50) NOT NULL, user_id INT NOT NULL, INDEX IDX_404021BFA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE inventory (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, listing_id INT NOT NULL, INDEX IDX_B12D4A36D4619D1A (listing_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE inventory_item (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, quantity INT NOT NULL, `condition` VARCHAR(50) DEFAULT NULL, user_id INT NOT NULL, INDEX IDX_55BDEA30A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE level (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE listing (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, inventory_item_id INT NOT NULL, INDEX IDX_CB0048D4536BF4A2 (inventory_item_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE match_stat (id INT AUTO_INCREMENT NOT NULL, goals INT NOT NULL, play_time INT NOT NULL, player_id INT NOT NULL, event_id INT NOT NULL, INDEX IDX_41D74E5399E6F5DF (player_id), INDEX IDX_41D74E5371F7E88B (event_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE player (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, birth_date DATE DEFAULT NULL, license_number VARCHAR(100) DEFAULT NULL, jersey_number INT DEFAULT NULL, position VARCHAR(50) DEFAULT NULL, status VARCHAR(50) DEFAULT NULL, strong_foot VARCHAR(20) DEFAULT NULL, level_id INT DEFAULT NULL, team_id INT DEFAULT NULL, INDEX IDX_98197A655FB14BA7 (level_id), INDEX IDX_98197A65296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sanction (id INT AUTO_INCREMENT NOT NULL, reason LONGTEXT NOT NULL, date DATE NOT NULL, player_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_6D6491AF99E6F5DF (player_id), INDEX IDX_6D6491AFA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tactic_slot (id INT AUTO_INCREMENT NOT NULL, pos_x DOUBLE PRECISION NOT NULL, pos_y DOUBLE PRECISION NOT NULL, formation_id INT NOT NULL, player_id INT NOT NULL, INDEX IDX_F1EA0E7B5200282E (formation_id), INDEX IDX_F1EA0E7B99E6F5DF (player_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE attendance ADD CONSTRAINT FK_6DE30D9199E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE attendance ADD CONSTRAINT FK_6DE30D9171F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE card ADD CONSTRAINT FK_161498D37EF67064 FOREIGN KEY (match_stat_id) REFERENCES match_stat (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A57599E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE formation ADD CONSTRAINT FK_404021BFA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE inventory ADD CONSTRAINT FK_B12D4A36D4619D1A FOREIGN KEY (listing_id) REFERENCES listing (id)');
        $this->addSql('ALTER TABLE inventory_item ADD CONSTRAINT FK_55BDEA30A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE listing ADD CONSTRAINT FK_CB0048D4536BF4A2 FOREIGN KEY (inventory_item_id) REFERENCES inventory_item (id)');
        $this->addSql('ALTER TABLE match_stat ADD CONSTRAINT FK_41D74E5399E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE match_stat ADD CONSTRAINT FK_41D74E5371F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A655FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A65296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE sanction ADD CONSTRAINT FK_6D6491AF99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE sanction ADD CONSTRAINT FK_6D6491AFA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE tactic_slot ADD CONSTRAINT FK_F1EA0E7B5200282E FOREIGN KEY (formation_id) REFERENCES formation (id)');
        $this->addSql('ALTER TABLE tactic_slot ADD CONSTRAINT FK_F1EA0E7B99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE attendance DROP FOREIGN KEY FK_6DE30D9199E6F5DF');
        $this->addSql('ALTER TABLE attendance DROP FOREIGN KEY FK_6DE30D9171F7E88B');
        $this->addSql('ALTER TABLE card DROP FOREIGN KEY FK_161498D37EF67064');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A57599E6F5DF');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575A76ED395');
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7296CD8AE');
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7A76ED395');
        $this->addSql('ALTER TABLE formation DROP FOREIGN KEY FK_404021BFA76ED395');
        $this->addSql('ALTER TABLE inventory DROP FOREIGN KEY FK_B12D4A36D4619D1A');
        $this->addSql('ALTER TABLE inventory_item DROP FOREIGN KEY FK_55BDEA30A76ED395');
        $this->addSql('ALTER TABLE listing DROP FOREIGN KEY FK_CB0048D4536BF4A2');
        $this->addSql('ALTER TABLE match_stat DROP FOREIGN KEY FK_41D74E5399E6F5DF');
        $this->addSql('ALTER TABLE match_stat DROP FOREIGN KEY FK_41D74E5371F7E88B');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A655FB14BA7');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A65296CD8AE');
        $this->addSql('ALTER TABLE sanction DROP FOREIGN KEY FK_6D6491AF99E6F5DF');
        $this->addSql('ALTER TABLE sanction DROP FOREIGN KEY FK_6D6491AFA76ED395');
        $this->addSql('ALTER TABLE tactic_slot DROP FOREIGN KEY FK_F1EA0E7B5200282E');
        $this->addSql('ALTER TABLE tactic_slot DROP FOREIGN KEY FK_F1EA0E7B99E6F5DF');
        $this->addSql('DROP TABLE attendance');
        $this->addSql('DROP TABLE card');
        $this->addSql('DROP TABLE evaluation');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE formation');
        $this->addSql('DROP TABLE inventory');
        $this->addSql('DROP TABLE inventory_item');
        $this->addSql('DROP TABLE level');
        $this->addSql('DROP TABLE listing');
        $this->addSql('DROP TABLE match_stat');
        $this->addSql('DROP TABLE player');
        $this->addSql('DROP TABLE sanction');
        $this->addSql('DROP TABLE tactic_slot');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE `user`');
    }
}
