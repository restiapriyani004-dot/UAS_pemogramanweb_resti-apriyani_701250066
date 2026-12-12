CREATE DATABASE IF NOT EXISTS db_daftar_film
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_daftar_film;

CREATE TABLE IF NOT EXISTS films (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  genre VARCHAR(80) NOT NULL,
  durasi SMALLINT UNSIGNED NOT NULL,
  harga INT UNSIGNED NOT NULL,
  jadwal TIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO films (judul, genre, durasi, harga, jadwal) VALUES
('Film Aksi Cakrawala', 'Action', 120, 40000, '20:00'),
('Cinta 1990', 'Romance', 110, 40000, '20:00'),
('Spiderman-Man', 'Action', 130, 45000, '19:00'),
('Kisah Pahlawan', 'Drama', 125, 35000, '17:00'),
('KKN di Desa Penari', 'Horror', 120, 40000, '15:00'),
('Avengers Endgame', 'Action', 181, 50000, '13:00');
