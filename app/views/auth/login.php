<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk · Nyariin.id</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<link href="https://api.fontshare.com/v2/css?f[]=general-sans@500,600,700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>
<body>
<div class="login-wrapper">
  <div class="login-card">
    <a href="<?= url('page/beranda') ?>" class="brand" style="margin-bottom:22px;">
      <span class="logo-mark">N</span>
      <span class="brand-name">Nyariin<span class="brand-dot">.id</span></span>
    </a>

    <h1 class="login-title">Masuk ke akunmu</h1>
    <p class="login-sub">Gunakan NIM untuk mahasiswa, atau username untuk admin dan satpam/petugas OB.</p>

    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <form action="<?= url('auth/prosesLogin') ?>" method="POST">
      <?= csrfField() ?>
      <label class="form-label-nyariin" for="username">NIM / Username</label>
      <input type="text" id="username" name="username" class="form-control-nyariin" placeholder="Nomor Induk Mahasiswa atau username petugas" required autofocus>

      <label class="form-label-nyariin" for="password">Kata Sandi</label>
      <div class="password-field-wrap">
        <input type="password" id="password" name="password" class="form-control-nyariin" placeholder="Masukkan kata sandi" required>
      </div>

      <button type="submit" class="btn-primary-nyariin">Masuk</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="<?= url('auth/register') ?>">Daftar di sini</a></p>
    <a href="<?= url('page/beranda') ?>" class="auth-back">Kembali ke beranda</a>
  </div>
</div>
<script src="<?= asset('js/password-toggle.js') ?>"></script>
</body>
</html>
