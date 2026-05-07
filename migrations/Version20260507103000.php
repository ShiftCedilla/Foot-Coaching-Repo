<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260507103000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Normalize player.position for PlayerPosition enum (lowercase, accents, drop invalid)';
    }

    public function up(Schema $schema): void
    {
        // Lowercase all existing values (ATTAQUANT -> attaquant)
        $this->addSql('UPDATE player SET position = LOWER(TRIM(position)) WHERE position IS NOT NULL');

        // Common accent variant in French
        $this->addSql("UPDATE player SET position = 'defenseur' WHERE position IN ('défenseur', 'defenseur')");

        // Clear anything that is not a valid enum backing value
        $this->addSql("UPDATE player SET position = NULL WHERE position IS NOT NULL AND position NOT IN ('attaquant', 'defenseur', 'milieu', 'gardien')");
    }

    public function down(Schema $schema): void
    {
        // No-op: cannot restore invalid / mixed-case strings reliably
    }
}
