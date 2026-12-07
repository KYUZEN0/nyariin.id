<?php
/**
 * generate_hash.php
 * Buka file ini lewat browser untuk membuat hash password yang valid.
 * Contoh: http://localhost/nyariin/generate_hash.php
 */

$passwordAdmin = 'admin123';
$hashAdmin = password_hash($passwordAdmin, PASSWORD_BCRYPT);

$passwordSatpam = 'satpam123';
$hashSatpam = password_hash($passwordSatpam, PASSWORD_BCRYPT);

$passwordMahasiswa = 'mahasiswa123';
$hashMahasiswa = password_hash($passwordMahasiswa, PASSWORD_BCRYPT);

echo "<h3>Hash untuk akun ADMIN</h3>";
echo "Password asli : " . $passwordAdmin . "<br>";
echo "Hash bcrypt   : " . $hashAdmin . "<br><br>";
echo "Jalankan di phpMyAdmin (tabel <b>admin</b>):<br>";
echo "<code>UPDATE admin SET password = '{$hashAdmin}' WHERE username = 'admin';</code>";

echo "<hr>";

echo "<h3>Hash untuk akun SATPAM / PETUGAS OB</h3>";
echo "Password asli : " . $passwordSatpam . "<br>";
echo "Hash bcrypt   : " . $hashSatpam . "<br><br>";
echo "Jalankan di phpMyAdmin (tabel <b>admin</b>):<br>";
echo "<code>UPDATE admin SET password = '{$hashSatpam}' WHERE username = 'satpam';</code>";

echo "<hr>";

echo "<h3>Hash untuk akun MAHASISWA contoh</h3>";
echo "Password asli : " . $passwordMahasiswa . "<br>";
echo "Hash bcrypt   : " . $hashMahasiswa . "<br><br>";
echo "Jalankan di phpMyAdmin (tabel <b>mahasiswa</b>):<br>";
echo "<code>UPDATE mahasiswa SET password = '{$hashMahasiswa}' WHERE nim = '2023510001';</code>";

echo "<hr><p style='color:red;'>PENTING: hapus file ini setelah dipakai, jangan sampai ikut ter-upload ke server produksi.</p>";
