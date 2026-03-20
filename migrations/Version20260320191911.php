<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260320191911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sylius_product DROP weight, DROP model3dPosition, DROP modelColor');
        $this->addSql('ALTER TABLE sylius_product_variant DROP modelColor');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sylius_product ADD weight DOUBLE PRECISION DEFAULT NULL, ADD model3dPosition INT DEFAULT NULL, ADD modelColor VARCHAR(7) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_product_variant ADD modelColor VARCHAR(7) DEFAULT NULL');
    }
}
