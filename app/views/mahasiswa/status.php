<div class="card-panel mb-3">
  <div class="panel-title">Laporan Kehilangan</div>
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Lokasi</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($daftarKehilangan as $l): ?>
      <tr><td><?= e($l['nama_barang']) ?></td><td><?= e($l['lokasi']) ?></td><td><?= badgeStatus($l['status']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($daftarKehilangan)): ?>
      <tr><td colspan="3" class="empty-state">Belum ada laporan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="card-panel mb-3">
  <div class="panel-title">Laporan Temuan</div>
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Lokasi</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($daftarTemuan as $t): ?>
      <tr><td><?= e($t['nama_barang']) ?></td><td><?= e($t['lokasi']) ?></td><td><?= badgeStatus($t['status']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($daftarTemuan)): ?>
      <tr><td colspan="3" class="empty-state">Belum ada laporan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="card-panel">
  <div class="panel-title">Klaim Saya</div>
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Bukti yang Diajukan</th><th>Status</th><th>Catatan Admin</th></tr></thead>
    <tbody>
    <?php foreach ($daftarKlaim as $k): ?>
      <tr>
        <td><?= e($k['nama_barang']) ?></td>
        <td class="small text-muted"><?= e($k['bukti_klaim']) ?></td>
        <td><?= badgeStatus($k['status']) ?></td>
        <td class="small text-muted"><?= e($k['catatan_admin'] ?: '-') ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarKlaim)): ?>
      <tr><td colspan="4" class="empty-state">Belum ada klaim diajukan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
