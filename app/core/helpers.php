<?php

// Polyfill untuk hosting dengan PHP < 8.0 (mis. beberapa paket di InfinityFree)
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

function formatTanggal(string $tanggal): string
{
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function formatTanggalWaktu(string $tanggal): string
{
    return formatTanggal($tanggal) . ', ' . date('H:i', strtotime($tanggal));
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function e(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfVerify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && $token !== '' && hash_equals(csrfToken(), $token);
}

function url(string $path = ''): string
{
    return BASE_URL . '/index.php?route=' . ltrim($path, '/');
}

function asset(string $path = ''): string
{
    $path = ltrim($path, '/');
    $file = __DIR__ . '/../../public/assets/' . $path;
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return BASE_URL . '/assets/' . $path . $version;
}

function labelKategori(string $kategori): string
{
    $map = [
        'dompet' => 'Dompet', 'kartu_identitas' => 'Kartu Identitas', 'elektronik' => 'Elektronik',
        'alat_tulis' => 'Alat Tulis', 'pakaian' => 'Pakaian', 'kunci' => 'Kunci', 'lainnya' => 'Lainnya',
    ];
    return $map[$kategori] ?? ucfirst($kategori);
}

function waLink(?string $noHp, string $pesan = ''): string
{
    if (!$noHp) return '';
    $noHp = preg_replace('/[^0-9]/', '', $noHp);
    if (str_starts_with($noHp, '0')) {
        $noHp = '62' . substr($noHp, 1);
    } elseif (!str_starts_with($noHp, '62')) {
        $noHp = '62' . $noHp;
    }
    return 'https://wa.me/' . $noHp . ($pesan ? '?text=' . rawurlencode($pesan) : '');
}

function trendPill(int $ini, int $lalu): string
{
    if ($lalu === 0 && $ini === 0) {
        return '<span class="trend-pill trend-flat">Baru</span>';
    }
    if ($lalu === 0) {
        return '<span class="trend-pill trend-up">↑ Baru</span>';
    }
    $persen = round((($ini - $lalu) / $lalu) * 100);
    if ($persen > 0) return "<span class=\"trend-pill trend-up\">↑ {$persen}%</span>";
    if ($persen < 0) return "<span class=\"trend-pill trend-down\">↓ " . abs($persen) . "%</span>";
    return '<span class="trend-pill trend-flat">Stabil</span>';
}

function badgeStatus(string $status): string
{
    $map = [
        'dicari' => ['warning', 'Dicari'],
        'cocok_ditemukan' => ['info', 'Ada Kemungkinan Cocok'],
        'selesai' => ['success', 'Selesai'],
        'belum_diklaim' => ['warning', 'Belum Diklaim'],
        'diklaim' => ['info', 'Sedang Diklaim'],
        'dikembalikan' => ['success', 'Dikembalikan'],
        'menunggu' => ['warning', 'Menunggu'],
        'disetujui' => ['success', 'Disetujui'],
        'ditolak' => ['danger', 'Ditolak'],
        'aktif' => ['success', 'Aktif'],
        'nonaktif' => ['secondary', 'Nonaktif'],
    ];
    [$class, $label] = $map[$status] ?? ['secondary', ucfirst($status)];
    return "<span class=\"badge bg-{$class}\">{$label}</span>";
}
