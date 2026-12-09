CREATE DATABASE IF NOT EXISTS db_shopease_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_shopease_crud;

DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(120) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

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
    CONSTRAINT fk_w12_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    position VARCHAR(100) NOT NULL,
    address TEXT NULL,
    hire_date DATE NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Default admin: admin (atau admin@shopease.example) / admin123
INSERT INTO users (username, email, password, name, role) VALUES
('admin', 'admin@shopease.example', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'ShopEase Administrator', 'admin');

INSERT INTO categories (name, slug, description) VALUES
('Electronics', 'electronics', 'Smart gadgets, audio gear, and daily tech essentials.'),
('Fashion', 'fashion', 'Modern apparel, footwear, and everyday essentials.'),
('Accessories', 'accessories', 'Watches, wallets, bags, and sleek personal accessories.'),
('Home & Living', 'home-living', 'Minimalist lighting, organizers, and room decor.');

INSERT INTO products (category_id, name, description, price, stock, image, status) VALUES
(1, 'Wireless Headphones', 'Headphone nirkabel dengan peredam bising aktif dan daya tahan baterai 24 jam.', 299000, 15, NULL, 'active'),
(1, 'Smart Watch', 'Jam tangan pintar tahan air dengan pelacakan aktivitas harian dan notifikasi.', 450000, 10, NULL, 'active'),
(2, 'Basic T-Shirt', 'Kaos katun combed 30s lembut dan nyaman untuk aktivitas sehari-hari.', 120000, 30, NULL, 'active'),
(3, 'Minimalist Wallet', 'Dompet kulit sintetis tipis dengan slot kartu praktis bergaya modern.', 175000, 20, NULL, 'active'),
(4, 'Desk Lamp', 'Lampu meja LED minimalis dengan pengaturan kecerahan sentuh.', 210000, 12, NULL, 'active');

INSERT INTO employees (employee_code, name, email, phone, position, address, hire_date, status) VALUES
('EMP-001', 'Budi Santoso', 'budi.santoso@shopease.example', '081234560001', 'Store Manager', 'Jl. Teknik Kimia No. 10, Surabaya', '2025-01-15', 'Active'),
('EMP-002', 'Siti Rahma', 'siti.rahma@shopease.example', '081234560002', 'Inventory Staff', 'Jl. Keputih Tegal No. 22, Surabaya', '2025-06-01', 'Active');
