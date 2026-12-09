CREATE DATABASE IF NOT EXISTS db_vaselle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_vaselle;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    price INT NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recipient_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    shipping_address TEXT NOT NULL,
    notes TEXT NULL,
    payment_method VARCHAR(60) NOT NULL,
    total_amount INT NOT NULL,
    status ENUM('Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price INT NOT NULL,
    subtotal INT NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Default akun:
-- Admin: admin@vaselle.com / admin123
-- Customer: customer@vaselle.com / customer123
INSERT INTO users (name, email, password, role) VALUES
('Vaselle Administrator', 'admin@vaselle.com', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'admin'),
('Wildan Kevin', 'customer@vaselle.com', '$2y$10$1FmWk6kCpXnkdrJScMy4XeeixN3psBH34RQBRXsnQ5HID6Cwwn5EK', 'customer');

INSERT INTO products (name, category, price, stock, description, image, status) VALUES
('Imperial Blue Porcelain', 'VAS PORSELEN', 950000, 5, 'Vas porselen klasik dengan motif biru kobalt yang dilukis secara presisi untuk ruang tamu elegan.', NULL, 'Active'),
('Elise Sculptural Vase', 'VAS KERAMIK', 850000, 8, 'Vas keramik artistik bertekstur matte dengan siluet lengkung modern untuk menonjolkan bunga kering maupun segar.', NULL, 'Active'),
('Golden Heritage Urn', 'VAS ANTIK', 1250000, 4, 'Guci dekoratif bergaya klasik dengan aksen keemasan yang memberi nuansa mewah pada interior rumah.', NULL, 'Active'),
('Serenity White Vase', 'VAS MINIMALIS', 520000, 12, 'Vas putih bersih dengan desain minimalis Skandinavia yang cocok untuk meja kerja maupun rak pajangan.', NULL, 'Active'),
('Crystal Bloom Vase', 'VAS KRISTAL', 1100000, 6, 'Vas kaca kristal bening berpotongan geometris yang memantulkan cahaya alami secara anggun.', NULL, 'Active'),
('Royal Heritage Jar', 'DEKORASI MEJA', 780000, 7, 'Wadah dekoratif bertutup dengan detail ukiran halus untuk melengkapi sudut ruang keluarga.', NULL, 'Active');
