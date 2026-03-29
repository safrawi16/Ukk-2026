-- ============================================
-- DATABASE: Aplikasi Pengaduan Sarana Sekolah
-- ============================================

CREATE DATABASE IF NOT EXISTS db_pengaduan_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pengaduan_sekolah;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT(5) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    nis INT(10) PRIMARY KEY,
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT(5) AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

-- Tabel Input Aspirasi
CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_pelaporan INT(5) AUTO_INCREMENT PRIMARY KEY,
    nis INT(10) NOT NULL,
    id_kategori INT(5) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    ket VARCHAR(255) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nis) REFERENCES siswa(nis) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Aspirasi (status & feedback)
CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspirasi INT(5) AUTO_INCREMENT PRIMARY KEY,
    id_pelaporan INT(5) NOT NULL,
    status ENUM('Menunggu','Proses','Selesai') DEFAULT 'Menunggu',
    id_kategori INT(5) NOT NULL,
    feedback TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi(id_pelaporan) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
) ENGINE=InnoDB;

-- ============================================
-- DATA AWAL
-- ============================================

-- Admin default (password: admin123)
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Kategori default
INSERT INTO kategori (ket_kategori) VALUES
('Kebersihan'),
('Fasilitas Kelas'),
('Toilet'),
('Kantin'),
('Perpustakaan'),
('Laboratorium'),
('Lapangan Olahraga'),
('Parkir'),
('Lainnya');

-- Siswa contoh (password: siswa123)
INSERT INTO siswa (nis, nama_siswa, kelas, password) VALUES
(1234567890, 'Budi Santoso', 'XII RPL 1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(1234567891, 'Siti Rahayu', 'XII RPL 2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(1234567892, 'Ahmad Fauzi', 'XII TKJ 1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
