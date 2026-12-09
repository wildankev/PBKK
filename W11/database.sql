CREATE DATABASE IF NOT EXISTS db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_shopease;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    price INT NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO categories (name, slug, description) VALUES
('Electronics', 'electronics', 'Smart gadgets, audio gear, and daily tech essentials.'),
('Fashion', 'fashion', 'Modern apparel, footwear, and everyday essentials.'),
('Accessories', 'accessories', 'Watches, wallets, bags, and sleek personal accessories.'),
('Home & Living', 'home-living', 'Minimalist lighting, organizers, and room decor.');

INSERT INTO products (category_id, name, description, price, stock, image, status) VALUES
(1, 'Wireless Headphones', 'Headphone nirkabel dengan peredam bising aktif dan daya tahan baterai hingga 24 jam.', 299000, 15, NULL, 'active'),
(1, 'Smart Watch', 'Jam tangan pintar tahan air dengan pelacakan aktivitas harian dan notifikasi cerdas.', 450000, 10, NULL, 'active'),
(2, 'Basic T-Shirt', 'Kaos katun combed 30s yang lembut, sejuk, dan nyaman dipakai sepanjang hari.', 120000, 30, NULL, 'active'),
(3, 'Minimalist Wallet', 'Dompet kulit sintetis tipis dengan slot kartu praktis untuk gaya modern.', 175000, 20, NULL, 'active'),
(4, 'Desk Lamp', 'Lampu meja LED minimalis dengan pengaturan tingkat kecerahan sentuh.', 210000, 12, NULL, 'active');
