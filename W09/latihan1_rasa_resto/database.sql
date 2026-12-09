CREATE DATABASE IF NOT EXISTS db_rasa_resto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_rasa_resto;

DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(120) NOT NULL,
    kategori ENUM('Makanan', 'Minuman', 'Dessert') NOT NULL DEFAULT 'Makanan',
    harga INT NOT NULL,
    deskripsi TEXT NULL,
    foto VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Default akun: admin / admin123
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'Administrator', 'admin');

INSERT INTO menus (nama_menu, kategori, harga, deskripsi, foto) VALUES
('Nasi Goreng Spesial', 'Makanan', 25000, 'Nasi goreng dengan telur mata sapi, ayam suwir, kerupuk, dan acar segar.', NULL),
('Chicken Steak', 'Makanan', 42000, 'Dada ayam panggang disajikan dengan saus blackpepper, kentang goreng, dan sayuran.', NULL),
('Es Teh Manis', 'Minuman', 8000, 'Teh melati pilihan yang diseduh segar dengan gula murni dan es batu.', NULL),
('Lemon Tea', 'Minuman', 12000, 'Perpaduan teh dingin menyegarkan dengan perasan jeruk lemon asli.', NULL),
('Roti Bakar', 'Dessert', 18000, 'Roti panggang renyah dengan topping cokelat keju lumer.', NULL);
