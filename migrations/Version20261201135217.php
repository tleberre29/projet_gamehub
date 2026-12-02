<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201135217 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom_categorie VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE jeu (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(50) NOT NULL, description LONGTEXT NOT NULL, nb_joueurs INT NOT NULL, duree_moyenne INT NOT NULL, age_minimum INT NOT NULL, est_contenu_id INT DEFAULT NULL, INDEX IDX_82E48DB5CD67B75E (est_contenu_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reservation (id INT AUTO_INCREMENT NOT NULL, date_reservation DATETIME NOT NULL, prend_part_id INT NOT NULL, reserve_id INT NOT NULL, INDEX IDX_42C84955CF5A8E84 (prend_part_id), INDEX IDX_42C849555913AEBF (reserve_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soiree (id INT AUTO_INCREMENT NOT NULL, date_soiree DATETIME NOT NULL, max_participants INT NOT NULL, nom_soiree VARCHAR(255) NOT NULL, est_joue_id INT NOT NULL, INDEX IDX_131F30D249D1C36 (est_joue_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, email VARCHAR(50) NOT NULL, mot_de_passe VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL, date_modification DATETIME NOT NULL, roles JSON NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE jeu ADD CONSTRAINT FK_82E48DB5CD67B75E FOREIGN KEY (est_contenu_id) REFERENCES categorie (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955CF5A8E84 FOREIGN KEY (prend_part_id) REFERENCES soiree (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C849555913AEBF FOREIGN KEY (reserve_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE soiree ADD CONSTRAINT FK_131F30D249D1C36 FOREIGN KEY (est_joue_id) REFERENCES jeu (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE jeu DROP FOREIGN KEY FK_82E48DB5CD67B75E');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955CF5A8E84');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C849555913AEBF');
        $this->addSql('ALTER TABLE soiree DROP FOREIGN KEY FK_131F30D249D1C36');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE jeu');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE soiree');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
