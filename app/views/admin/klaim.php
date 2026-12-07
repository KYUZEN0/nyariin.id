<p class="text-muted small mb-3">Verifikasi bukti kepemilikan yang diajukan mahasiswa sebelum barang dikembalikan.</p>

<div class="card-panel">
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Pengklaim</th><th>Bukti yang Diajukan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($daftarKlaim as $k): ?>
      <tr>
        <td><?= e($k['nama_barang']) ?></td>
        <td><?= e($k['nama_pengklaim']) ?> <span class="text-muted small">(<?= e($k['nim']) ?>)</span></td>
        <td class="small" style="max-width:280px;"><?= e($k['bukti_klaim']) ?></td>
        <td><?= formatTanggal($k['created_at']) ?></td>
        <td><?= badgeStatus($k['status']) ?></td>
        <td class="text-end">
          <?php if ($k['status'] === 'menunggu'): ?>
            <button class="btn btn-sm btn-outline-secondary" onclick='bukaProses(<?= json_encode($k) ?>)'>Proses</button>
          <?php else: ?>
            <span class="text-muted small"><?= e($k['catatan_admin'] ?: '-') ?></span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarKlaim)): ?>
      <tr><td colspan="6" class="empty-state">Belum ada klaim masuk.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="modalProses" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="<?= url('admin/prosesKlaim') ?>" method="POST">
      <?= csrfField() ?>
      <div class="modal-header">
        <h5 class="modal-title">Proses Klaim</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_klaim" id="f_id_klaim">
        <p><strong id="f_barang"></strong></p>
        <p class="small text-muted" id="f_bukti"></p>
        <label class="form-label-nyariin">Keputusan</label>
        <select name="keputusan" class="form-control-nyariin" required>
          <option value="disetujui">Setujui — barang dikembalikan ke pengklaim</option>
          <option value="ditolak">Tolak — bukti belum meyakinkan</option>
        </select>
        <label class="form-label-nyariin">Catatan (opsional)</label>
        <textarea name="catatan_admin" class="form-control-nyariin" rows="3" placeholder="Alasan keputusan, misalnya untuk arsip"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn-primary-nyariin">Simpan Keputusan</button>
      </div>
    </form>
  </div>
</div>

<script>
function bukaProses(k) {
  document.getElementById('f_id_klaim').value = k.id_klaim;
  document.getElementById('f_barang').innerText = k.nama_barang;
  document.getElementById('f_bukti').innerText = k.bukti_klaim;
  new bootstrap.Modal(document.getElementById('modalProses')).show();
}
</script>
