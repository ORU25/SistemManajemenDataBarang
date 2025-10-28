-- Database: sistem_manajemen_barang
CREATE DATABASE IF NOT EXISTS sistem_manajemen_barang;
USE sistem_manajemen_barang;

-- Tabel: barang
CREATE TABLE IF NOT EXISTS barang (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode_barang (kode_barang),
    INDEX idx_nama_barang (nama_barang),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sampel
INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, deskripsi) VALUES
('BRG001', 'Laptop ASUS ROG', 'Elektronik', 15000000.00, 10, 'Laptop gaming dengan spesifikasi tinggi'),
('BRG002', 'Mouse Logitech G502', 'Aksesoris', 750000.00, 25, 'Mouse gaming dengan sensor presisi tinggi'),
('BRG003', 'Keyboard Mechanical RGB', 'Aksesoris', 1200000.00, 15, 'Keyboard mechanical dengan lampu RGB'),
('BRG004', 'Monitor LG 27 inch', 'Elektronik', 3500000.00, 8, 'Monitor IPS 27 inch Full HD'),
('BRG005', 'Webcam Logitech C920', 'Elektronik', 1500000.00, 12, 'Webcam Full HD untuk streaming'),
('BRG006', 'Headset HyperX Cloud', 'Aksesoris', 900000.00, 20, 'Headset gaming dengan audio surround'),
('BRG007', 'SSD Samsung 1TB', 'Komponen', 1800000.00, 30, 'SSD NVMe M.2 dengan kecepatan tinggi'),
('BRG008', 'RAM Corsair 16GB', 'Komponen', 1200000.00, 18, 'RAM DDR4 16GB untuk gaming'),
('BRG009', 'Mousepad Extended', 'Aksesoris', 250000.00, 50, 'Mousepad ukuran besar anti-slip'),
('BRG010', 'USB Hub 7 Port', 'Aksesoris', 350000.00, 40, 'USB Hub dengan 7 port USB 3.0');
