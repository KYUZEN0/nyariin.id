# Nyariin.id — Platform Lapor & Lacak Barang Hilang Kampus

Sistem lost & found kampus berbasis PHP Native (MVC) + MySQL.

## Fitur
- **Mahasiswa/Civitas**: daftar akun, lapor kehilangan, lapor temuan, cari barang temuan, ajukan klaim, lihat status semua laporan.
- **Admin (Satpam/Kemahasiswaan)**: dashboard statistik, kelola laporan kehilangan, kelola laporan temuan (termasuk catat temuan manual), verifikasi & putuskan klaim.

## Instalasi di XAMPP (Lokal)

1. Extract folder `nyariin` ke `C:\xampp\htdocs\`
2. Buka `http://localhost/phpmyadmin/`, buat database baru bernama `db_nyariin`
3. Pilih database itu, klik tab **Import**, pilih file `database/nyariin.sql`, klik **Go**
4. Buka `config/config.php`, sesuaikan `DB_PORT` (3307 kalau MySQL XAMPP kamu custom port, atau 3306 kalau default)
5. Buka `http://localhost/nyariin/generate_hash.php` di browser, salin hash yang muncul, jalankan query `UPDATE` yang ditampilkan lewat phpMyAdmin (tab SQL) untuk akun admin dan mahasiswa contoh
6. Buka `http://localhost/nyariin/public/`

## Akun Default (setelah generate_hash)

| Role | Username/NIM | Password |
|---|---|---|
| Admin | admin | admin123 |
| Mahasiswa (contoh) | 2023510001 | mahasiswa123 |
| Satpam | satpam | satpam123 |

Mahasiswa lain bisa daftar sendiri lewat halaman **Daftar Akun**.

## Struktur Folder
```
nyariin/
├── app/
│   ├── controllers/    (AuthController, PageController, MahasiswaController, AdminController)
│   ├── models/         (Admin, Mahasiswa, LaporanKehilangan, LaporanTemuan, Klaim)
│   ├── views/          (auth, mahasiswa, admin, page, layouts)
│   └── core/           (Router, Controller, Model, Database, helpers)
├── config/config.php
├── database/nyariin.sql
├── public/             (document root — arahkan sini kalau di hosting)
└── generate_hash.php   (HAPUS setelah dipakai di server produksi)
```

## Catatan Keamanan
- Setelah setup awal selesai, **hapus file `generate_hash.php`** dari server (jangan biarkan ter-upload ke hosting produksi).
- Ganti password default admin & mahasiswa contoh sebelum dipakai sungguhan.
