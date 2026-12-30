CREATE DATABASE IF NOT EXISTS `244242008`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `244242008`;

CREATE TABLE IF NOT EXISTS kategori_konsol (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE,
    tarif_per_jam INT NOT NULL,
    deskripsi VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS unit_rental (
    id_unit INT AUTO_INCREMENT PRIMARY KEY,
    kode_unit VARCHAR(20) NOT NULL UNIQUE,
    nama_station VARCHAR(100) NOT NULL,
    id_kategori INT NOT NULL,
    jumlah_stik INT NOT NULL DEFAULT 2,
    kondisi VARCHAR(50) NOT NULL DEFAULT 'Bagus',
    status ENUM('Tersedia', 'Sedang Main', 'Maintenance') NOT NULL DEFAULT 'Tersedia',
    catatan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_unit_kategori
        FOREIGN KEY (id_kategori)
        REFERENCES kategori_konsol(id_kategori)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO kategori_konsol (id_kategori, nama_kategori, tarif_per_jam, deskripsi) VALUES
(1, 'PlayStation 5', 15000, 'TV 43 inch, 2 stik'),
(2, 'PlayStation 4', 10000, 'TV 32 inch, game bola & GTA'),
(3, 'PlayStation 3', 6000, 'TV 32 inch, game PES')
ON DUPLICATE KEY UPDATE nama_kategori=VALUES(nama_kategori);

INSERT INTO unit_rental (kode_unit, nama_station, id_kategori, jumlah_stik, kondisi, status, catatan) VALUES
('PS5-01', 'Firman Reza Alamzah', 1, 2, 'Bagus', 'Sedang Main', 'Main 2 jam'),
('PS4-01', 'Reza', 2, 2, 'Bagus', 'Tersedia', 'Siap dipakai')
ON DUPLICATE KEY UPDATE kode_unit=VALUES(kode_unit);

INSERT INTO users (username, email, password, role) VALUES
('firman', 'firman@rentalps.local', '$2y$10$2zQe6.t8QwTuwbBxYQSePeUJBHGn2nfjP9E8vxhoUg4FzB38AJGKu', 'admin'),
('reza', 'reza@rentalps.local', '$2y$10$zNQ3KuTa8cd8iMAPVQsvze.FHqz.NdYdYXxF81bITBjd1kYRzVi5S', 'user')
ON DUPLICATE KEY UPDATE username=VALUES(username);
