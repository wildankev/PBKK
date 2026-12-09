CREATE DATABASE IF NOT EXISTS db_siakad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_siakad;

DROP TABLE IF EXISTS nilai;
DROP TABLE IF EXISTS krs;
DROP TABLE IF EXISTS mata_kuliah;
DROP TABLE IF EXISTS dosen;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL DEFAULT 'Laki-laki',
    jurusan VARCHAR(100) NOT NULL,
    angkatan INT NOT NULL,
    email VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nidn VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    bidang_keahlian VARCHAR(150) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(20) NOT NULL UNIQUE,
    nama_mk VARCHAR(120) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    dosen_id INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mk_dosen FOREIGN KEY (dosen_id) REFERENCES dosen(id) ON DELETE SET NULL
);

CREATE TABLE krs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT NOT NULL,
    mata_kuliah_id INT NOT NULL,
    tahun_akademik VARCHAR(20) NOT NULL,
    semester ENUM('Ganjil', 'Genap') NOT NULL DEFAULT 'Ganjil',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_krs_mhs FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
    CONSTRAINT fk_krs_mk FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    UNIQUE KEY uq_krs_mhs_mk_ta (mahasiswa_id, mata_kuliah_id, tahun_akademik, semester)
);

CREATE TABLE nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    krs_id INT NOT NULL UNIQUE,
    nilai_angka DECIMAL(5,2) NOT NULL,
    nilai_huruf VARCHAR(2) NOT NULL,
    bobot DECIMAL(3,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nilai_krs FOREIGN KEY (krs_id) REFERENCES krs(id) ON DELETE CASCADE
);

-- Default akun: admin / admin123
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$6rAfwtMkjh1dsm7pNiShkua5RB9RnusuClhO7bi9KEUoGf4bV/TXa', 'Administrator SIAKAD', 'admin');

-- Seed 6 Mahasiswa
INSERT INTO mahasiswa (nim, nama, jenis_kelamin, jurusan, angkatan, email) VALUES
('5025241001', 'Aditya Pratama', 'Laki-laki', 'Teknik Informatika', 2024, 'aditya.pratama@its.ac.id'),
('5025241002', 'Siti Nurhaliza', 'Perempuan', 'Teknik Informatika', 2024, 'siti.nurhaliza@its.ac.id'),
('5025241003', 'Budi Santoso', 'Laki-laki', 'Sistem Informasi', 2024, 'budi.santoso@its.ac.id'),
('5025241004', 'Dewi Lestari', 'Perempuan', 'Teknik Informatika', 2023, 'dewi.lestari@its.ac.id'),
('5025241005', 'Rizky Ramadhan', 'Laki-laki', 'Rekayasa Perangkat Lunak', 2024, 'rizky.ramadhan@its.ac.id'),
('5025241265', 'A. Wildan Kevin Assyauqi', 'Laki-laki', 'Teknik Informatika', 2024, 'wildan.kevin@its.ac.id');

-- Seed 4 Dosen
INSERT INTO dosen (nidn, nama, email, bidang_keahlian) VALUES
('0012058501', 'Dr. Fajar Baskoro, S.Kom., M.T.', 'fajar.baskoro@its.ac.id', 'Rekayasa Perangkat Lunak & Kerangka Kerja'),
('0024088202', 'Ir. Siti Rochimah, M.T., Ph.D.', 'siti.rochimah@its.ac.id', 'Jaminan Kualitas Perangkat Lunak'),
('0015118803', 'Rizky Januar Akbar, S.Kom., M.Eng.', 'rizky.januar@its.ac.id', 'Sistem Basis Data & Arsitektur Web'),
('0008039004', 'Bintang Nuralamsyah, S.Kom., M.Sc.', 'bintang.nur@its.ac.id', 'Algoritma & Struktur Data');

-- Seed 7 Mata Kuliah
INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, dosen_id) VALUES
('IF101', 'Dasar Pemrograman', 4, 1, 4),
('IF102', 'Struktur Data', 3, 2, 4),
('IF201', 'Sistem Basis Data', 3, 3, 3),
('IF202', 'Pemrograman Berorientasi Objek', 3, 3, 1),
('IF203', 'Pemrograman Web', 3, 4, 3),
('IF301', 'Pemrograman Berbasis Kerangka Kerja', 3, 5, 1),
('IF303', 'Rekayasa Kebutuhan Perangkat Lunak', 3, 5, 2);

-- Seed 12 KRS
INSERT INTO krs (id, mahasiswa_id, mata_kuliah_id, tahun_akademik, semester) VALUES
(1, 1, 5, '2026/2027', 'Ganjil'),
(2, 1, 6, '2026/2027', 'Ganjil'),
(3, 1, 7, '2026/2027', 'Ganjil'),
(4, 2, 5, '2026/2027', 'Ganjil'),
(5, 2, 6, '2026/2027', 'Ganjil'),
(6, 3, 3, '2026/2027', 'Ganjil'),
(7, 3, 4, '2026/2027', 'Ganjil'),
(8, 4, 6, '2026/2027', 'Ganjil'),
(9, 4, 7, '2026/2027', 'Ganjil'),
(10, 5, 1, '2026/2027', 'Ganjil'),
(11, 6, 6, '2026/2027', 'Ganjil'),
(12, 6, 7, '2026/2027', 'Ganjil');

-- Seed 12 Nilai
INSERT INTO nilai (krs_id, nilai_angka, nilai_huruf, bobot) VALUES
(1, 88.50, 'A', 4.00),
(2, 81.00, 'AB', 3.50),
(3, 72.00, 'B', 3.00),
(4, 90.00, 'A', 4.00),
(5, 86.50, 'A', 4.00),
(6, 79.00, 'AB', 3.50),
(7, 68.00, 'B', 3.00),
(8, 63.00, 'BC', 2.50),
(9, 77.00, 'AB', 3.50),
(10, 58.00, 'C', 2.00),
(11, 91.00, 'A', 4.00),
(12, 87.00, 'A', 4.00);
