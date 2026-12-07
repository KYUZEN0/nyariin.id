<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar · Nyariin.id</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<link href="https://api.fontshare.com/v2/css?f[]=general-sans@500,600,700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>
<body>
<div class="login-wrapper">
  <div class="login-card wide">
    <a href="<?= url('page/beranda') ?>" class="brand" style="margin-bottom:22px;">
      <span class="logo-mark">N</span>
      <span class="brand-name">Nyariin<span class="brand-dot">.id</span></span>
    </a>

    <h1 class="login-title">Daftar akun mahasiswa</h1>
    <p class="login-sub">Gratis. Cukup NIM dan sedikit data untuk mulai lapor dan mencari barang. Akun diverifikasi admin sebelum bisa dipakai.</p>

    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <form action="<?= url('auth/prosesRegister') ?>" method="POST">
      <?= csrfField() ?>
      <label class="form-label-nyariin" for="nim">NIM</label>
      <input type="text" id="nim" name="nim" class="form-control-nyariin" required>

      <label class="form-label-nyariin" for="nama_lengkap">Nama Lengkap</label>
      <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control-nyariin" required>

      <label class="form-label-nyariin" for="email">Email</label>
      <input type="email" id="email" name="email" class="form-control-nyariin">

      <label class="form-label-nyariin" for="no_hp">No. HP</label>
      <input type="text" id="no_hp" name="no_hp" class="form-control-nyariin">

      <label class="form-label-nyariin" for="password">Kata Sandi</label>
      <div class="password-field-wrap">
        <input type="password" id="password" name="password" class="form-control-nyariin" required>
      </div>

      <button type="submit" class="btn-primary-nyariin">Daftar</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="<?= url('auth/login') ?>">Masuk di sini</a></p>
    <a href="<?= url('page/beranda') ?>" class="auth-back">Kembali ke beranda</a>
  </div>
</div>
<script src="<?= asset('js/password-toggle.js') ?>"></script>
</body>
</html>
