<?php
$kategoriInfo = [
    'dompet' => ['label' => 'Dompet', 'bg' => '#ecfdf5', 'accent' => '#10b981'],
    'kartu_identitas' => ['label' => 'Kartu Identitas', 'bg' => '#eff6ff', 'accent' => '#3b82f6'],
    'elektronik' => ['label' => 'Elektronik', 'bg' => '#f5f3ff', 'accent' => '#8b5cf6'],
    'alat_tulis' => ['label' => 'Alat Tulis', 'bg' => '#fffbeb', 'accent' => '#f59e0b'],
    'pakaian' => ['label' => 'Pakaian', 'bg' => '#fdf2f8', 'accent' => '#ec4899'],
    'kunci' => ['label' => 'Kunci', 'bg' => '#fff7ed', 'accent' => '#f97316'],
    'lainnya' => ['label' => 'Lainnya', 'bg' => '#f3f4f6', 'accent' => '#6b7280'],
];

$temuanRingkas = array_map(function ($t) use ($kategoriInfo) {
    return [
        'name' => $t['nama_barang'],
        'loc' => $t['lokasi'],
        'category' => $kategoriInfo[$t['kategori']]['label'] ?? labelKategori($t['kategori']),
    ];
}, array_slice($temuanTerbaru, 0, 4));

$boxIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Nyariin.id — papan lost & found kampus untuk lapor kehilangan, lapor temuan, dan klaim barang.">
<title>Nyariin.id · Lapor & lacak barang hilang kampus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<link href="https://api.fontshare.com/v2/css?f[]=general-sans@500,600,700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>
<body class="landing">

<nav class="landing-nav">
  <div class="nav-inner">
    <a href="<?= url('page/beranda') ?>" class="brand">
      <span class="logo-mark">N</span>
      <span class="brand-name">Nyariin<span class="brand-dot">.id</span></span>
    </a>
    <div class="nav-menu">
      <a href="#temuan">Temuan</a>
      <a href="#kategori">Kategori</a>
      <a href="#cara-kerja">Cara Kerja</a>
    </div>
    <div class="nav-actions">
      <a href="<?= url('auth/login') ?>" class="nav-link-cta">Masuk</a>
      <a href="<?= url('auth/register') ?>" class="nav-cta">Daftar</a>
    </div>
  </div>
</nav>

<main>
  <section class="hero-section">
    <div class="hero-inner">
      <span class="eyebrow"><span class="dot"></span> Papan lost & found kampus</span>
      <h1 class="hero-title">Barang hilang di kampus,<br><span class="highlight">akhirnya kelacak.</span></h1>
      <p class="hero-lede">
        <strong>Nyariin.id</strong> menyatukan laporan kehilangan, laporan temuan, dan klaim barang
        dalam satu papan. Nggak perlu lagi scroll grup chat yang terus ketimpa.
      </p>

      <div class="search-shell">
        <div class="search-box">
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
          </svg>
          <input type="text" id="demoSearch" placeholder="Coba cari: dompet, botol, flashdisk..." autocomplete="off" aria-label="Cari contoh barang temuan">
          <span class="search-kbd">Cari</span>
        </div>
        <div class="search-preview" id="demoResults" aria-live="polite"></div>
        <p class="search-hint">Pratinjau pencarian. Masuk untuk melihat seluruh barang temuan dan mengajukan klaim.</p>
      </div>

      <div class="hero-actions">
        <a href="<?= url('auth/register') ?>" class="btn-primary-nyariin">
          Mulai sekarang
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5 5 5-5 5"/>
          </svg>
        </a>
        <a href="<?= url('auth/login') ?>" class="btn-soft">Saya sudah punya akun</a>
      </div>

      <div class="hero-meta">
        <span><strong><?= (int)$totalDikembalikan ?></strong> barang sudah kembali</span>
        <span class="meta-sep">·</span>
        <span><strong><?= (int)$totalMahasiswa ?></strong> mahasiswa terdaftar</span>
      </div>
    </div>
  </section>

  <section class="section" id="temuan">
    <div class="section-inner">
      <div class="section-head">
        <div>
          <h2 class="section-title">Temuan terbaru</h2>
          <p class="section-sub">Barang yang baru masuk ke papan. Siapa tahu salah satunya punyamu.</p>
        </div>
        <a href="<?= url('auth/login') ?>" class="section-link">Lihat semua <span aria-hidden="true">→</span></a>
      </div>

      <div class="finding-grid">
        <?php foreach (array_slice($temuanTerbaru, 0, 3) as $t): ?>
          <?php
            $info = $kategoriInfo[$t['kategori']] ?? $kategoriInfo['lainnya'];
            $fotoUrl = BASE_URL . '/uploads/barang/' . rawurlencode($t['foto']);
          ?>
          <a class="finding-card" href="<?= url('auth/login') ?>" aria-label="Lihat <?= e($t['nama_barang']) ?>">
            <div class="finding-media" style="--cat-bg: <?= $info['bg'] ?>; --cat-accent: <?= $info['accent'] ?>;">
              <?php if (!empty($t['foto'])): ?>
                <img src="<?= e($fotoUrl) ?>" alt="<?= e($t['nama_barang']) ?>" loading="lazy">
              <?php else: ?>
                <span class="finding-icon"><?= $boxIcon ?></span>
              <?php endif; ?>
              <span class="finding-badge"><?= e($info['label']) ?></span>
            </div>
            <div class="finding-body">
              <h3 class="finding-name"><?= e($t['nama_barang']) ?></h3>
              <div class="finding-meta">
                <span><?= e($t['lokasi']) ?></span>
                <span><?= formatTanggal($t['waktu_temuan']) ?></span>
              </div>
              <div class="finding-footer">
                <span class="finding-status">Belum diklaim</span>
                <span class="finding-arrow" aria-hidden="true">→</span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>

        <?php if (empty($temuanTerbaru)): ?>
          <div class="finding-empty">Belum ada barang temuan yang diposting. Jadilah yang pertama melapor.</div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section section-alt" id="kategori">
    <div class="section-inner">
      <div class="section-head">
        <div>
          <h2 class="section-title">Temukan berdasarkan kategori</h2>
          <p class="section-sub">Pilih jenis barang, lalu lihat contoh temuan yang cocok.</p>
        </div>
      </div>
      <div class="category-chips">
        <?php foreach ($kategoriInfo as $key => $info): ?>
          <button type="button" class="chip" data-query="<?= e($info['label']) ?>"><?= e($info['label']) ?></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="cara-kerja">
    <div class="section-inner">
      <div class="section-head centered">
        <div>
          <h2 class="section-title">Cara kerja Nyariin.id</h2>
          <p class="section-sub">Tiga langkah. Tanpa ribet.</p>
        </div>
      </div>

      <div class="steps-grid">
        <article class="step-card">
          <span class="step-num">01</span>
          <div class="step-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 5.25v13.5m6.75-6.75H5.25"/>
            </svg>
          </div>
          <h3>Lapor</h3>
          <p>Catat barang yang hilang atau temuan dengan ciri, lokasi, dan waktu yang jelas.</p>
        </article>

        <article class="step-card">
          <span class="step-num">02</span>
          <div class="step-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
            </svg>
          </div>
          <h3>Cocokkan</h3>
          <p>Telusuri papan temuan dan cek laporan yang kemungkinan cocok dengan barangmu.</p>
        </article>

        <article class="step-card">
          <span class="step-num">03</span>
          <div class="step-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
          </div>
          <h3>Klaim</h3>
          <p>Ajukan bukti kepemilikan. Admin memverifikasi sebelum barang dikembalikan.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="section-inner">
      <div class="cta-panel">
        <span class="eyebrow"><span class="dot"></span> Siap mulai?</span>
        <h2>Barangmu nunggu buat balik.</h2>
        <p>Daftar sekarang, mulai lapor atau cari barang yang hilang di kampus.</p>
        <div class="hero-actions">
          <a href="<?= url('auth/register') ?>" class="btn-primary-nyariin">Daftar sekarang</a>
          <a href="<?= url('auth/login') ?>" class="btn-soft">Masuk ke akun</a>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="landing-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <span class="logo-mark">N</span>
      <span>© <?= date('Y') ?> Nyariin.id · Lapor. Temukan. Klaim.</span>
    </div>
    <div class="footer-links">
      <a href="#temuan">Temuan</a>
      <a href="#kategori">Kategori</a>
      <a href="#cara-kerja">Cara Kerja</a>
      <a href="<?= url('auth/login') ?>">Masuk</a>
    </div>
  </div>
</footer>

<script>
const demoData = <?= json_encode($temuanRingkas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const input = document.getElementById('demoSearch');
const results = document.getElementById('demoResults');
const packageIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>';

function renderResults(query) {
  const term = (query || '').trim().toLowerCase();
  results.innerHTML = '';

  if (!term) return;

  const matches = demoData.filter(function (item) {
    return item.name.toLowerCase().includes(term) ||
      item.loc.toLowerCase().includes(term) ||
      item.category.toLowerCase().includes(term);
  });

  if (matches.length === 0) {
    const empty = document.createElement('div');
    empty.className = 'sd-empty';
    empty.textContent = 'Belum ada contoh yang cocok. Coba kata lain.';
    results.appendChild(empty);
    return;
  }

  matches.slice(0, 3).forEach(function (item) {
    const card = document.createElement('div');
    card.className = 'sd-card';

    const icon = document.createElement('span');
    icon.className = 'sd-icon';
    icon.innerHTML = packageIcon;

    const copy = document.createElement('div');
    const name = document.createElement('div');
    name.className = 'sd-name';
    name.textContent = item.name;
    const loc = document.createElement('div');
    loc.className = 'sd-loc';
    loc.textContent = item.loc + ' · ' + item.category;
    copy.appendChild(name);
    copy.appendChild(loc);

    card.appendChild(icon);
    card.appendChild(copy);
    results.appendChild(card);
  });
}

input.addEventListener('input', function (event) {
  renderResults(event.target.value);
});

document.querySelectorAll('.chip[data-query]').forEach(function (chip) {
  chip.addEventListener('click', function () {
    input.value = chip.dataset.query;
    renderResults(input.value);
    document.querySelector('.search-box').scrollIntoView({ behavior: 'smooth', block: 'center' });
    input.focus({ preventScroll: true });
  });
});
</script>
</body>
</html>
