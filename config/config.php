<?php
/**
 * NYARIIN.ID - Konfigurasi Global Aplikasi
 */

// ==== Konfigurasi Database ====
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'db_nyariin');
define('DB_USER', 'root');
define('DB_PASS', '');

// ==== Konfigurasi Aplikasi ====
define('BASE_URL', 'http://localhost/nyariin/public');
define('APP_NAME', 'Nyariin.id');

// ==== Path Upload ====
define('UPLOAD_BARANG', __DIR__ . '/../public/uploads/barang/');
define('UPLOAD_KLAIM', __DIR__ . '/../public/uploads/klaim/');

// ==== Session ====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==== Error Reporting ====
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Jakarta');
