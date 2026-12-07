<?php
$role = $_SESSION['role'] ?? '';
$currentRoute = $_GET['route'] ?? '';
$nama = $_SESSION['nama'] ?? 'Pengguna';
$initial = strtoupper(substr($nama, 0, 1));
$roleLabel = ['admin' => 'Admin', 'satpam' => 'Satpam / Petugas OB'][$role] ?? 'Mahasiswa';
$workspaceLabel = ['admin' => 'Admin workspace', 'satpam' => 'Satpam workspace'][$role] ?? 'Mahasiswa workspace';
$homeRoute = ['admin' => 'admin/dashboard', 'satpam' => 'admin/tambah-temuan'][$role] ?? 'mahasiswa/dashboard';

$navIcon = function (string $name): string {
    $icons = [
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.125 1.125 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>',
        'search' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>',
        'plus-box' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
        'grid' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>',
        'clipboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 3.75h4.5M9 3.75h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 15 21.75H9a2.25 2.25 0 0 1-2.25-2.25V6A2.25 2.25 0 0 1 9 3.75Z"/>',
        'check-badge' => '<path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 2.25 2.25L15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>',
        'logout' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9 0-3-3m3 3-3 3"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">' . ($icons[$name] ?? '') . '</svg>';
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'Dashboard') ?> · Nyariin.id</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<link href="https://api.fontshare.com/v2/css?f[]=general-sans@500,600,700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="sidebar" id="sidebar" aria-label="Navigasi utama">
  <div class="sidebar-brand">
    <a href="<?= url($homeRoute) ?>" class="brand">
      <span class="logo-mark">N</span>
      <span class="brand-text">
        <strong>Nyariin.id</strong>
        <small>Lost & found kampus</small>
      </span>
    </a>
  </div>

  <div class="sidebar-nav">
    <div class="nav-label">Menu</div>

    <?php if ($role === 'mahasiswa'): ?>
      <a href="<?= url('mahasiswa/dashboard') ?>" class="<?= str_starts_with($currentRoute, 'mahasiswa/dashboard') ? 'active' : '' ?>">
        <?= $navIcon('home') ?> Beranda
      </a>
      <a href="<?= url('mahasiswa/lapor-kehilangan') ?>" class="<?= str_starts_with($currentRoute, 'mahasiswa/lapor-kehilangan') ? 'active' : '' ?>">
        <?= $navIcon('search') ?> Lapor Kehilangan
      </a>
      <a href="<?= url('mahasiswa/lapor-temuan') ?>" class="<?= str_starts_with($currentRoute, 'mahasiswa/lapor-temuan') ? 'active' : '' ?>">
        <?= $navIcon('plus-box') ?> Lapor Temuan
      </a>
      <a href="<?= url('mahasiswa/cari-barang') ?>" class="<?= str_starts_with($currentRoute, 'mahasiswa/cari-barang') || str_starts_with($currentRoute, 'mahasiswa/ajukan-klaim') ? 'active' : '' ?>">
        <?= $navIcon('grid') ?> Cari Barang
      </a>
      <a href="<?= url('mahasiswa/status') ?>" class="<?= str_starts_with($currentRoute, 'mahasiswa/status') ? 'active' : '' ?>">
        <?= $navIcon('clipboard') ?> Status Saya
      </a>

    <?php elseif ($role === 'admin'): ?>
      <a href="<?= url('admin/dashboard') ?>" class="<?= str_starts_with($currentRoute, 'admin/dashboard') ? 'active' : '' ?>">
        <?= $navIcon('home') ?> Dashboard
      </a>
      <a href="<?= url('admin/laporan-kehilangan') ?>" class="<?= str_starts_with($currentRoute, 'admin/laporan-kehilangan') ? 'active' : '' ?>">
        <?= $navIcon('search') ?> Laporan Kehilangan
      </a>
      <a href="<?= url('admin/laporan-temuan') ?>" class="<?= str_starts_with($currentRoute, 'admin/laporan-temuan') || str_starts_with($currentRoute, 'admin/tambah-temuan') || str_starts_with($currentRoute, 'admin/tambahTemuan') ? 'active' : '' ?>">
        <?= $navIcon('plus-box') ?> Laporan Temuan
      </a>
      <a href="<?= url('admin/klaim') ?>" class="<?= str_starts_with($currentRoute, 'admin/klaim') ? 'active' : '' ?>">
        <?= $navIcon('check-badge') ?> Verifikasi Klaim
      </a>
      <a href="<?= url('admin/akun') ?>" class="<?= str_starts_with($currentRoute, 'admin/akun') ? 'active' : '' ?>">
        <?= $navIcon('users') ?> Kelola Akun
      </a>

    <?php elseif ($role === 'satpam'): ?>
      <a href="<?= url('admin/tambah-temuan') ?>" class="<?= str_starts_with($currentRoute, 'admin/tambah-temuan') || str_starts_with($currentRoute, 'admin/simpanTemuanAdmin') ? 'active' : '' ?>">
        <?= $navIcon('plus-box') ?> Lapor Temuan
      </a>
    <?php endif; ?>
  </div>

  <div class="sidebar-footer">
    <div class="user-chip">
      <div class="user-avatar"><?= e($initial) ?></div>
      <div style="min-width:0;">
        <div class="user-name"><?= e($nama) ?></div>
        <div class="user-role"><?= e($roleLabel) ?></div>
      </div>
    </div>
    <form method="post" action="<?= url('auth/logout') ?>">
      <?= csrfField() ?>
      <button type="submit" class="btn-logout">
        <?= $navIcon('logout') ?> Keluar
      </button>
    </form>
  </div>
</nav>

<div class="main-content">
  <header class="topbar">
    <div class="topbar-inner">
      <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" aria-label="Buka menu" onclick="document.getElementById('sidebar').classList.toggle('show')">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <div style="min-width:0;">
          <div class="topbar-eyebrow"><?= e($workspaceLabel) ?></div>
          <h1><?= e($title ?? '') ?></h1>
        </div>
      </div>
      <div class="topbar-actions">
        <div class="topbar-user">
          <span class="avatar-sm"><?= e($initial) ?></span>
          <?= e($nama) ?>
        </div>
      </div>
    </div>
  </header>

  <main class="page-body">
    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    <?php endif; ?>

    <?= $content ?? '' ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/password-toggle.js') ?>"></script>
</body>
</html>
