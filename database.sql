USE laundry_api;
CREATE DATABASE IF NOT EXISTS laundry_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundry_api;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    api_token VARCHAR(128) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    no_hp VARCHAR(25) NOT NULL UNIQUE,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_nota VARCHAR(30) NOT NULL UNIQUE,
    pelanggan_id INT NOT NULL,
    berat_kg DECIMAL(6,2) NOT NULL,
    paket ENUM('reguler', 'kilat') NOT NULL DEFAULT 'reguler',
    catatan_cucian TEXT DEFAULT NULL,
    kategori_ai ENUM('biasa', 'noda', 'rawan_luntur') NOT NULL DEFAULT 'biasa',
    saran_penanganan TEXT DEFAULT NULL,
    sumber_kategori ENUM('ai', 'manual') NOT NULL DEFAULT 'manual',
    status ENUM('diterima', 'dicuci', 'diserika', 'siap', 'diambil', 'batal') NOT NULL DEFAULT 'diterima',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer FOREIGN KEY (pelanggan_id) REFERENCES customers(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO users (username, nama, password_hash) VALUES
('petugas1', 'Petugas 1', '$2y$10$8PO8mpXKsCS2KHillice/exVOaDjMp3GfNfcadux.WHf2VK9zHQ7C'),
('petugas2', 'Petugas 2', '$2y$10$8PO8mpXKsCS2KHillice/exVOaDjMp3GfNfcadux.WHf2VK9zHQ7C'),
('petugas3', 'Petugas 3', '$2y$10$8PO8mpXKsCS2KHillice/exVOaDjMp3GfNfcadux.WHf2VK9zHQ7C'),
('petugas4', 'Petugas 4', '$2y$10$8PO8mpXKsCS2KHillice/exVOaDjMp3GfNfcadux.WHf2VK9zHQ7C');
