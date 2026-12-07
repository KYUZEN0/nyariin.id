-- =====================================================================
-- NYARIIN.ID - Platform Lapor & Lacak Barang Hilang Kampus
-- Database: MySQL 8.x
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_nyariin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nyariin;

-- =====================================================================
-- 1. TABEL ADMIN (Satpam / Bagian Kemahasiswaan)
-- =====================================================================
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) DEFAULT 'Satpam',
    role ENUM('admin','satpam') NOT NULL DEFAULT 'admin',
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- 2. TABEL MAHASISWA / CIVITAS AKADEMIKA
-- =====================================================================
CREATE TABLE mahasiswa (
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    no_hp VARCHAR(20) NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('menunggu','aktif','nonaktif') DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- 3. TABEL LAPORAN KEHILANGAN
-- =====================================================================
CREATE TABLE laporan_kehilangan (
    id_lk INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    kategori ENUM('dompet','kartu_identitas','elektronik','alat_tulis','pakaian','kunci','lainnya') NOT NULL,
    ciri_ciri TEXT NULL,
    lokasi VARCHAR(150) NOT NULL,
    waktu_hilang DATETIME NOT NULL,
    foto VARCHAR(255) NULL,
    status ENUM('dicari','cocok_ditemukan','selesai') DEFAULT 'dicari',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- 4. TABEL LAPORAN TEMUAN
-- =====================================================================
CREATE TABLE laporan_temuan (
    id_lt INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NULL,              -- diisi jika pelapor adalah mahasiswa
    id_admin INT NULL,                  -- diisi jika dicatat langsung oleh admin/satpam
    nama_barang VARCHAR(100) NOT NULL,
    kategori ENUM('dompet','kartu_identitas','elektronik','alat_tulis','pakaian','kunci','lainnya') NOT NULL,
    ciri_ciri TEXT NULL,
    lokasi VARCHAR(150) NOT NULL,
    waktu_temuan DATETIME NOT NULL,
    foto VARCHAR(255) NULL,
    status ENUM('belum_diklaim','diklaim','dikembalikan') DEFAULT 'belum_diklaim',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa) ON DELETE SET NULL,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 5. TABEL KLAIM
-- =====================================================================
CREATE TABLE klaim (
    id_klaim INT AUTO_INCREMENT PRIMARY KEY,
    id_lt INT NOT NULL,
    id_mahasiswa INT NOT NULL,          -- yang mengklaim
    bukti_klaim TEXT NOT NULL,          -- deskripsi ciri detail sebagai bukti kepemilikan
    status ENUM('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
    catatan_admin TEXT NULL,
    diproses_oleh INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_lt) REFERENCES laporan_temuan(id_lt) ON DELETE CASCADE,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa) ON DELETE CASCADE,
    FOREIGN KEY (diproses_oleh) REFERENCES admin(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- SEED DATA AWAL
-- =====================================================================

-- Admin default (password placeholder — ganti dengan hash bcrypt, lihat README langkah 5)
INSERT INTO admin (username, password, nama_lengkap, jabatan, role) VALUES
('admin', '$2y$10$PLACEHOLDER_GANTI_DENGAN_HASH_BCRYPT', 'Petugas Keamanan Kampus', 'Satpam', 'admin'),
('satpam', '$2y$10$PLACEHOLDER_GANTI_DENGAN_HASH_BCRYPT', 'Petugas Satpam Kampus', 'Satpam', 'satpam');

-- Contoh mahasiswa
INSERT INTO mahasiswa (nim, nama_lengkap, email, no_hp, password, status) VALUES
('2023510001', 'Rina Amelia', 'rina@example.com', '081234567890', '$2y$10$PLACEHOLDER_GANTI_DENGAN_HASH_BCRYPT', 'aktif');
