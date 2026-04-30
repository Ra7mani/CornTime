<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260430192054 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE cinema (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, address VARCHAR(500) NOT NULL, city VARCHAR(100) NOT NULL, phone VARCHAR(20) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE genre (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, slug VARCHAR(60) NOT NULL, UNIQUE INDEX UNIQ_835033F8989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hall (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, total_seats INT NOT NULL, cinema_id INT NOT NULL, INDEX IDX_1B8FA83FB4CB84B6 (cinema_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE movie (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, synopsis LONGTEXT DEFAULT NULL, duration INT NOT NULL, rating DOUBLE PRECISION DEFAULT NULL, poster_url VARCHAR(500) DEFAULT NULL, banner_url VARCHAR(500) DEFAULT NULL, release_date DATE DEFAULT NULL, is_featured TINYINT DEFAULT 0 NOT NULL, badge VARCHAR(50) DEFAULT NULL, created_at DATETIME NOT NULL, genre_id INT NOT NULL, UNIQUE INDEX UNIQ_1D5EF26F989D9B62 (slug), INDEX IDX_1D5EF26F4296D31F (genre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reservation (id INT AUTO_INCREMENT NOT NULL, booking_code VARCHAR(20) NOT NULL, status VARCHAR(20) DEFAULT \'confirmed\' NOT NULL, total_price DOUBLE PRECISION NOT NULL, payment_method VARCHAR(50) DEFAULT \'card\', created_at DATETIME NOT NULL, full_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, showtime_id INT NOT NULL, seat_id INT NOT NULL, user_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_42C849556F8412D6 (booking_code), INDEX IDX_42C8495528BE1523 (showtime_id), INDEX IDX_42C84955C1DAFE35 (seat_id), INDEX IDX_42C84955A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE seat (id INT AUTO_INCREMENT NOT NULL, row_label VARCHAR(5) NOT NULL, seat_number INT NOT NULL, type VARCHAR(20) DEFAULT \'standard\' NOT NULL, hall_id INT NOT NULL, INDEX IDX_3D5C366652AFCFD6 (hall_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE showtime (id INT AUTO_INCREMENT NOT NULL, start_time DATETIME NOT NULL, end_time DATETIME NOT NULL, price DOUBLE PRECISION NOT NULL, language VARCHAR(20) DEFAULT \'VF\' NOT NULL, movie_id INT NOT NULL, hall_id INT NOT NULL, INDEX IDX_3248D918F93B6FC (movie_id), INDEX IDX_3248D9152AFCFD6 (hall_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, phone VARCHAR(20) DEFAULT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8 ENGINE = InnoDB');
        $this->addSql('ALTER TABLE hall ADD CONSTRAINT FK_1B8FA83FB4CB84B6 FOREIGN KEY (cinema_id) REFERENCES cinema (id)');
        $this->addSql('ALTER TABLE movie ADD CONSTRAINT FK_1D5EF26F4296D31F FOREIGN KEY (genre_id) REFERENCES genre (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C8495528BE1523 FOREIGN KEY (showtime_id) REFERENCES showtime (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955C1DAFE35 FOREIGN KEY (seat_id) REFERENCES seat (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE seat ADD CONSTRAINT FK_3D5C366652AFCFD6 FOREIGN KEY (hall_id) REFERENCES hall (id)');
        $this->addSql('ALTER TABLE showtime ADD CONSTRAINT FK_3248D918F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id)');
        $this->addSql('ALTER TABLE showtime ADD CONSTRAINT FK_3248D9152AFCFD6 FOREIGN KEY (hall_id) REFERENCES hall (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hall DROP FOREIGN KEY FK_1B8FA83FB4CB84B6');
        $this->addSql('ALTER TABLE movie DROP FOREIGN KEY FK_1D5EF26F4296D31F');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C8495528BE1523');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955C1DAFE35');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955A76ED395');
        $this->addSql('ALTER TABLE seat DROP FOREIGN KEY FK_3D5C366652AFCFD6');
        $this->addSql('ALTER TABLE showtime DROP FOREIGN KEY FK_3248D918F93B6FC');
        $this->addSql('ALTER TABLE showtime DROP FOREIGN KEY FK_3248D9152AFCFD6');
        $this->addSql('DROP TABLE cinema');
        $this->addSql('DROP TABLE genre');
        $this->addSql('DROP TABLE hall');
        $this->addSql('DROP TABLE movie');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE seat');
        $this->addSql('DROP TABLE showtime');
        $this->addSql('DROP TABLE `user`');
    }
}
