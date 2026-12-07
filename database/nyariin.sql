-- =====================================================================
-- NYARIIN.ID - Platform Lapor & Lacak Barang Hilang Kampus
-- Database: MySQL 5.7 / 8.x (MariaDB kompatibel)
-- =====================================================================

-- Nonaktifkan pengecekan foreign key supaya impor tidak gagal
-- karena urutan tabel, dan dapat dijalankan ulang (idempoten).
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS db_nyariin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nyariin;

-- Hapus tabel jika sudah ada (urutan bebas karena FK check mati di atas)
DROP TABLE IF EXISTS klaim;
DROP TABLE IF EXISTS laporan_temuan;
DROP TABLE IF EXISTS laporan_kehilangan;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS admin;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA AWAL
-- =====================================================================

-- Admin default (hash bcrypt untuk admin123 dan satpam123 — ganti sebelum dipakai produksi)
INSERT INTO admin (username, password, nama_lengkap, jabatan, role) VALUES
('admin', '$2y$10$Xd4WnPmM4GaRqnaq8j1v2exXpKh0XiAZG1WztwxgioHabMDXN4MAO', 'Petugas Keamanan Kampus', 'Satpam', 'admin'),
('satpam', '$2y$10$y1P.dzzsQbUsoEpOxAcamOF9qUP807xHd4ff4dSntzp53kIW9cH66', 'Petugas Satpam Kampus', 'Satpam', 'satpam');

-- Contoh mahasiswa (hash bcrypt untuk mahasiswa123)
INSERT INTO mahasiswa (nim, nama_lengkap, email, no_hp, password, status) VALUES
('2023510001', 'Rina Amelia', 'rina@example.com', '081234567890', '$2y$10$5k3NCx6cmIU8HsSs/0DgK.2quhdb.uEyurZX2HXrjxODTUernZDxe', 'aktif');

-- Kembalikan pengecekan foreign key
SET FOREIGN_KEY_CHECKS = 1;
