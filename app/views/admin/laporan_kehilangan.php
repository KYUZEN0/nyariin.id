<p class="text-muted small mb-3">Seluruh laporan kehilangan dari mahasiswa/civitas akademika. Hubungi pelapor langsung lewat WhatsApp kalau barangnya sudah ditemukan.</p>

<div class="card-panel">
  <table class="table-modern">
    <thead><tr><th>Barang</th><th>Kategori</th><th>Pelapor</th><th>Lokasi</th><th>Waktu Hilang</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($daftarLaporan as $l): ?>
      <tr>
        <td><?= e($l['nama_barang']) ?></td>
        <td><?= labelKategori($l['kategori']) ?></td>
        <td><?= e($l['nama_pelapor']) ?> <span class="text-muted small">(<?= e($l['nim']) ?>)</span></td>
        <td><?= e($l['lokasi']) ?></td>
        <td><?= formatTanggalWaktu($l['waktu_hilang']) ?></td>
        <td><?= badgeStatus($l['status']) ?></td>
        <td class="text-end" style="white-space:nowrap;">
          <?php if (!empty($l['no_hp'])): ?>
            <?php $pesan = "Halo {$l['nama_pelapor']}, terkait laporan kehilangan {$l['nama_barang']} yang Anda catat di Nyariin.id, ada kemungkinan barangnya sudah ditemukan. Bisa dikonfirmasi?"; ?>
            <a href="<?= waLink($l['no_hp'], $pesan) ?>" target="_blank" class="btn btn-sm" style="background:#25D366; color:#fff; font-weight:600;">WhatsApp</a>
          <?php else: ?>
            <span class="text-muted small">No. HP tidak ada</span>
          <?php endif; ?>
          <?php if ($l['status'] !== 'selesai'): ?>
            <form method="post" action="<?= url('admin/tandaiSelesaiKehilangan/' . $l['id_lk']) ?>" class="d-inline" onsubmit="return confirm('Tandai laporan ini selesai?')">
              <?= csrfField() ?>
              <button type="submit" class="btn btn-sm btn-outline-success">Selesai</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarLaporan)): ?>
      <tr><td colspan="7" class="empty-state">Belum ada laporan kehilangan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
