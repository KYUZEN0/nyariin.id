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
// BASE_URL disesuaikan otomatis dengan host dan folder tempat app dijalankan,
// supaya tidak error saat folder dipindah ke device lain.
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$baseDir = dirname($script);
$baseDir = rtrim($baseDir, '/');
if ($baseDir === '' || $baseDir === '/') {
    $baseDir = '';
}
define('BASE_URL', $scheme . '://' . $host . $baseDir);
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
