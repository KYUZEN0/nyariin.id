# Nyariin.id — Platform Lapor & Lacak Barang Hilang Kampus

Sistem lost & found kampus berbasis PHP Native (MVC) + MySQL.

## Fitur
- **Mahasiswa/Civitas**: daftar akun, lapor kehilangan, lapor temuan, cari barang temuan, ajukan klaim, lihat status semua laporan.
- **Admin (Satpam/Kemahasiswaan)**: dashboard statistik, kelola laporan kehilangan, kelola laporan temuan (termasuk catat temuan manual), verifikasi & putuskan klaim.

## Instalasi di XAMPP (Lokal)

1. Extract folder `nyariin` ke `C:\xampp\htdocs\`
2. Buka `http://localhost/phpmyadmin/`, buat database baru bernama `db_nyariin` — **opsional**, karena `database/nyariin.sql` sudah membuat database tersebut otomatis (`CREATE DATABASE IF NOT EXISTS db_nyariin; USE db_nyariin;`)
3. Pilih database itu, klik tab **Import**, pilih file `database/nyariin.sql`, klik **Go** (jika langkah 2 dilewati, impor lewat **Server → Import**; skrip tetap membuat dan memilih `db_nyariin` sendiri)
4. Buka `config/config.php`, sesuaikan `DB_PORT` (3307 kalau MySQL XAMPP kamu custom port, atau 3306 kalau default)
5. Hash di `database/nyariin.sql` masih placeholder, jadi buat hash bcrypt dulu lewat terminal, lalu jalankan hasilnya di phpMyAdmin (tab **SQL**):
   ```bash
   C:\xampp\php\php.exe -r "echo password_hash('admin123', PASSWORD_BCRYPT), PHP_EOL;"
   ```
   Ulangi perintah itu untuk `satpam123` dan `mahasiswa123`, lalu jalankan:
   ```sql
   UPDATE admin SET password = '<hash_admin>' WHERE username = 'admin';
   UPDATE admin SET password = '<hash_satpam>' WHERE username = 'satpam';
   UPDATE mahasiswa SET password = '<hash_mahasiswa>' WHERE nim = '2023510001';
   ```
6. Buka `http://localhost/nyariin/public/`

## Akun Default (setelah hash diisi)

| Role | Username/NIM | Password |
|---|---|---|
| Admin | admin | admin123 |
| Satpam | satpam | satpam123 |
| Mahasiswa (contoh) | 2023510001 | mahasiswa123 |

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
```

## Catatan Keamanan
- Hash default di `database/nyariin.sql` berupa placeholder; ganti lewat langkah 5 sebelum login.
- Ganti password default admin, satpam, & mahasiswa contoh sebelum dipakai sungguhan.
