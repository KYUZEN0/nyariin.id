<div class="welcome-strip">
  <div>
    <div class="welcome-eyebrow">Dashboard mahasiswa</div>
    <h2>Halo, <?= e($_SESSION['nama'] ?? 'Sobat') ?>.</h2>
    <p>Pantau laporan, temuan, dan klaim kamu di satu tempat.</p>
  </div>
  <div class="welcome-actions">
    <a href="<?= url('mahasiswa/lapor-kehilangan') ?>" class="btn-primary-nyariin">+ Lapor kehilangan</a>
    <a href="<?= url('mahasiswa/cari-barang') ?>" class="btn-soft">Cari barang</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-4">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Laporan Kehilangan</span>
        <span class="trend-pill trend-flat">Saya</span>
      </div>
      <div class="stat-value tabular"><?= (int)$totalLaporanSaya ?></div>
      <div class="stat-sub">Barang yang saya laporkan hilang</div>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Laporan Temuan</span>
        <span class="trend-pill trend-flat">Saya</span>
      </div>
      <div class="stat-value tabular"><?= (int)$totalTemuanSaya ?></div>
      <div class="stat-sub">Barang yang saya laporkan ditemukan</div>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Klaim Menunggu</span>
        <?php if ($totalKlaimMenunggu > 0): ?><span class="trend-pill trend-down">Diproses</span><?php else: ?><span class="trend-pill trend-flat">Kosong</span><?php endif; ?>
      </div>
      <div class="stat-value tabular"><?= (int)$totalKlaimMenunggu ?></div>
      <div class="stat-sub">Menunggu verifikasi admin</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card-panel h-100">
      <div class="panel-head">
        <div>
          <div class="panel-title">Laporan kehilangan terbaru</div>
          <div class="panel-sub">3 laporan paling baru dari kamu</div>
        </div>
        <a href="<?= url('mahasiswa/lapor-kehilangan') ?>" class="panel-link">Kelola</a>
      </div>
      <?php if (empty($laporanTerbaru)): ?>
        <p class="empty-state">Belum ada laporan. <a href="<?= url('mahasiswa/lapor-kehilangan') ?>" style="color:var(--accent-text); font-weight:600;">Lapor sekarang</a></p>
      <?php else: ?>
        <table class="table-modern">
          <thead><tr><th>Barang</th><th>Lokasi</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($laporanTerbaru as $l): ?>
            <tr><td><?= e($l['nama_barang']) ?></td><td class="text-muted"><?= e($l['lokasi']) ?></td><td><?= badgeStatus($l['status']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card-panel h-100">
      <div class="panel-head">
        <div>
          <div class="panel-title">Barang temuan belum diklaim</div>
          <div class="panel-sub">Siapa tahu ada punyamu</div>
        </div>
        <a href="<?= url('mahasiswa/cari-barang') ?>" class="panel-link">Lihat semua</a>
      </div>
      <?php if (empty($temuanBelumDiklaim)): ?>
        <p class="empty-state">Belum ada barang temuan.</p>
      <?php else: ?>
        <table class="table-modern">
          <thead><tr><th>Barang</th><th>Kategori</th><th>Lokasi</th></tr></thead>
          <tbody>
          <?php foreach ($temuanBelumDiklaim as $t): ?>
            <tr><td><?= e($t['nama_barang']) ?></td><td class="text-muted"><?= labelKategori($t['kategori']) ?></td><td class="text-muted"><?= e($t['lokasi']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
