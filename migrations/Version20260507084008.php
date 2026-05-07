<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260507084008 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE attendance DROP FOREIGN KEY `FK_6DE30D9199E6F5DF`');
        $this->addSql('ALTER TABLE attendance ADD CONSTRAINT FK_6DE30D9199E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE card DROP FOREIGN KEY `FK_161498D37EF67064`');
        $this->addSql('ALTER TABLE card ADD CONSTRAINT FK_161498D37EF67064 FOREIGN KEY (match_stat_id) REFERENCES match_stat (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY `FK_1323A57599E6F5DF`');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A57599E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE match_stat DROP FOREIGN KEY `FK_41D74E5399E6F5DF`');
        $this->addSql('ALTER TABLE match_stat ADD CONSTRAINT FK_41D74E5399E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE sanction DROP FOREIGN KEY `FK_6D6491AF99E6F5DF`');
        $this->addSql('ALTER TABLE sanction ADD CONSTRAINT FK_6D6491AF99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tactic_slot DROP FOREIGN KEY `FK_F1EA0E7B99E6F5DF`');
        $this->addSql('ALTER TABLE tactic_slot ADD CONSTRAINT FK_F1EA0E7B99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE attendance DROP FOREIGN KEY FK_6DE30D9199E6F5DF');
        $this->addSql('ALTER TABLE attendance ADD CONSTRAINT `FK_6DE30D9199E6F5DF` FOREIGN KEY (player_id) REFERENCES player (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE card DROP FOREIGN KEY FK_161498D37EF67064');
        $this->addSql('ALTER TABLE card ADD CONSTRAINT `FK_161498D37EF67064` FOREIGN KEY (match_stat_id) REFERENCES match_stat (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A57599E6F5DF');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT `FK_1323A57599E6F5DF` FOREIGN KEY (player_id) REFERENCES player (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE match_stat DROP FOREIGN KEY FK_41D74E5399E6F5DF');
        $this->addSql('ALTER TABLE match_stat ADD CONSTRAINT `FK_41D74E5399E6F5DF` FOREIGN KEY (player_id) REFERENCES player (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE sanction DROP FOREIGN KEY FK_6D6491AF99E6F5DF');
        $this->addSql('ALTER TABLE sanction ADD CONSTRAINT `FK_6D6491AF99E6F5DF` FOREIGN KEY (player_id) REFERENCES player (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE tactic_slot DROP FOREIGN KEY FK_F1EA0E7B99E6F5DF');
        $this->addSql('ALTER TABLE tactic_slot ADD CONSTRAINT `FK_F1EA0E7B99E6F5DF` FOREIGN KEY (player_id) REFERENCES player (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }
}
