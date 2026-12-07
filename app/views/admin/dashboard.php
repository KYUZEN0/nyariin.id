<div class="welcome-strip">
  <div>
    <div class="welcome-eyebrow">Ringkasan operasional</div>
    <h2>Semua laporan, satu papan.</h2>
    <p>Pantau laporan masuk dan verifikasi klaim mahasiswa tanpa berpindah tempat.</p>
  </div>
  <div class="welcome-actions">
    <a href="<?= url('admin/tambah-temuan') ?>" class="btn-primary-nyariin">+ Catat temuan</a>
    <a href="<?= url('admin/klaim') ?>" class="btn-soft">Verifikasi klaim</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Kehilangan Aktif</span>
        <?= trendPill($trendKehilangan['ini'], $trendKehilangan['lalu']) ?>
      </div>
      <div class="stat-value tabular"><?= (int)$totalDicari ?></div>
      <div class="stat-sub"><?= (int)$trendKehilangan['ini'] ?> laporan baru 7 hari terakhir</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Temuan Belum Diklaim</span>
        <?= trendPill($trendTemuan['ini'], $trendTemuan['lalu']) ?>
      </div>
      <div class="stat-value tabular"><?= (int)$totalBelumDiklaim ?></div>
      <div class="stat-sub"><?= (int)$trendTemuan['ini'] ?> temuan baru 7 hari terakhir</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Klaim Menunggu</span>
        <?php if ($klaimMenunggu > 0): ?><span class="trend-pill trend-down">Perlu aksi</span><?php else: ?><span class="trend-pill trend-flat">Aman</span><?php endif; ?>
      </div>
      <div class="stat-value tabular"><?= (int)$klaimMenunggu ?></div>
      <div class="stat-sub">Perlu diverifikasi admin</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Berhasil Dikembalikan</span>
        <span class="trend-pill trend-up">Total</span>
      </div>
      <div class="stat-value tabular"><?= (int)$totalDikembalikan ?></div>
      <div class="stat-sub">Sepanjang waktu</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card-panel h-100">
      <div class="panel-head">
        <div>
          <div class="panel-title">Laporan kehilangan terbaru</div>
          <div class="panel-sub">5 laporan paling baru masuk</div>
        </div>
        <a href="<?= url('admin/laporan-kehilangan') ?>" class="panel-link">Lihat semua</a>
      </div>
      <table class="table-modern">
        <thead><tr><th>Barang</th><th>Pelapor</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($laporanTerbaru as $l): ?>
          <tr><td><?= e($l['nama_barang']) ?></td><td class="text-muted"><?= e($l['nama_pelapor']) ?></td><td><?= badgeStatus($l['status']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (empty($laporanTerbaru)): ?>
          <tr><td colspan="3" class="empty-state">Belum ada laporan.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card-panel h-100">
      <div class="panel-head">
        <div>
          <div class="panel-title">Laporan temuan terbaru</div>
          <div class="panel-sub">5 laporan paling baru masuk</div>
        </div>
        <a href="<?= url('admin/laporan-temuan') ?>" class="panel-link">Lihat semua</a>
      </div>
      <table class="table-modern">
        <thead><tr><th>Barang</th><th>Pelapor</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($temuanTerbaru as $t): ?>
          <tr><td><?= e($t['nama_barang']) ?></td><td class="text-muted"><?= e($t['nama_pelapor']) ?> <span style="font-size:11px;">(<?= e($t['jenis_pelapor']) ?>)</span></td><td><?= badgeStatus($t['status']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (empty($temuanTerbaru)): ?>
          <tr><td colspan="3" class="empty-state">Belum ada laporan.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
