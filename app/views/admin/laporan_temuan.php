<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="text-muted mb-0 small">Seluruh laporan temuan, baik dari mahasiswa maupun yang dicatat langsung oleh admin/satpam.</p>
  <a href="<?= url('admin/tambah-temuan') ?>" class="btn-primary-nyariin">+ Catat Temuan Baru</a>
</div>

<div class="card-panel">
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Kategori</th><th>Pelapor</th><th>Lokasi</th><th>Waktu Temuan</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($daftarTemuan as $t): ?>
      <tr>
        <td><?= e($t['nama_barang']) ?></td>
        <td><?= labelKategori($t['kategori']) ?></td>
        <td><?= e($t['nama_pelapor']) ?> <span class="text-muted small">(<?= e($t['jenis_pelapor']) ?>)</span></td>
        <td><?= e($t['lokasi']) ?></td>
        <td><?= formatTanggalWaktu($t['waktu_temuan']) ?></td>
        <td><?= badgeStatus($t['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarTemuan)): ?>
      <tr><td colspan="6" class="empty-state">Belum ada laporan temuan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
