CREATE DATABASE IF NOT EXISTS db_ticketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ticketin;

DROP TABLE IF EXISTS e_tickets;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS ticket_types;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'officer', 'customer') NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT NULL,
    venue VARCHAR(180) NOT NULL,
    event_date DATE NOT NULL,
    event_time VARCHAR(20) NOT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_events_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE ticket_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(80) NOT NULL,
    price INT NOT NULL,
    quota INT NOT NULL,
    sold INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_ticket_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    ticket_type_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'Transfer Bank (Simulasi)',
    status ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_type FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE RESTRICT
);

CREATE TABLE e_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    ticket_code VARCHAR(50) NOT NULL UNIQUE,
    attendee_name VARCHAR(120) NOT NULL,
    status ENUM('valid', 'used') NOT NULL DEFAULT 'valid',
    checked_in_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_eticket_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Seed Users:
-- Admin: admin@ticketin.id / admin123
-- Officer: officer@ticketin.id / admin123
-- Customer: customer@ticketin.id / customer123
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'Super Admin TIKETIN', 'admin@ticketin.id', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'admin'),
(2, 'Ticket Officer Gerbang', 'officer@ticketin.id', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'officer'),
(3, 'A. Wildan Kevin', 'customer@ticketin.id', '$2y$10$1FmWk6kCpXnkdrJScMy4XeeixN3psBH34RQBRXsnQ5HID6Cwwn5EK', 'customer');

-- Seed 5 Categories (sesuai PRD Tiketin)
INSERT INTO categories (id, name, slug) VALUES
(1, 'Seminar & Workshop', 'seminar-workshop'),
(2, 'Konser & Pertunjukan', 'konser-pertunjukan'),
(3, 'Kegiatan Pendidikan', 'kegiatan-pendidikan'),
(4, 'Festival & Pameran', 'festival-pameran'),
(5, 'Kegiatan Komunitas', 'kegiatan-komunitas');

-- Seed 5 Events
INSERT INTO events (id, category_id, title, slug, description, venue, event_date, event_time, status) VALUES
(1, 1, 'ITS Tech Summit 2026', 'its-tech-summit-2026', 'Seminar nasional arsitektur perangkat lunak modern, cloud computing, dan AI engineering bersama praktisi industri.', 'Graha Sepuluh Nopember ITS, Surabaya', '2026-12-20', '09:00 WIB', 'published'),
(2, 2, 'Symphony of Informatics Night', 'symphony-of-informatics-night', 'Konser musik akustik dan pertunjukan seni kolaborasi mahasiswa Teknik Informatika.', 'Teater Terbuka ITS, Surabaya', '2026-12-26', '19:00 WIB', 'published'),
(3, 3, 'Bootcamp Laravel & CodeIgniter 4', 'bootcamp-laravel-ci4', 'Pelatihan intensif pemrograman web berbasis kerangka kerja PHP untuk mahasiswa tingkat menengah.', 'Gedung Tower 2 Ruang 401, ITS', '2026-12-28', '13:00 WIB', 'published'),
(4, 4, 'Surabaya Digital Expo 2026', 'surabaya-digital-expo-2026', 'Pameran karya inovasi startup kampus, produk IoT, dan teknologi kreatif se-Jawa Timur.', 'Balai Pemuda, Surabaya', '2027-01-10', '10:00 WIB', 'published'),
(5, 5, 'Open Source Campus Meetup', 'open-source-campus-meetup', 'Diskusi komunitas pengembang perangkat lunak terbuka dan sharing session proyek GitHub.', 'Informatics Learning Center, ITS', '2027-01-15', '15:30 WIB', 'published');

-- Seed Ticket Types (Regular & VIP per event)
INSERT INTO ticket_types (id, event_id, name, price, quota, sold) VALUES
(1, 1, 'Regular', 75000, 120, 1),
(2, 1, 'VIP', 175000, 30, 1),
(3, 2, 'Regular', 50000, 200, 0),
(4, 2, 'VIP', 120000, 40, 0),
(5, 3, 'Regular', 35000, 60, 0),
(6, 3, 'VIP', 90000, 20, 0),
(7, 4, 'Regular', 40000, 300, 0),
(8, 4, 'VIP', 100000, 50, 0),
(9, 5, 'Regular', 25000, 80, 0),
(10, 5, 'VIP', 60000, 20, 0);

-- Seed Sample Bookings & 1 Valid E-Ticket
INSERT INTO bookings (id, booking_code, user_id, event_id, ticket_type_id, quantity, total_price, payment_method, status) VALUES
(1, 'BKG-2026001', 3, 1, 1, 1, 75000, 'Transfer Bank (Simulasi)', 'paid'),
(2, 'BKG-2026002', 3, 1, 2, 1, 175000, 'E-Wallet QRIS (Simulasi)', 'pending');

INSERT INTO e_tickets (id, booking_id, ticket_code, attendee_name, status, checked_in_at) VALUES
(1, 1, 'TKT-ITS-2026001', 'A. Wildan Kevin', 'valid', NULL);
