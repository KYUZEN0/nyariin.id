<div class="row g-3">
  <div class="col-lg-5">
    <div class="card-panel">
      <div class="panel-title">Lapor Barang Temuan</div>
      <form action="<?= url('mahasiswa/simpanTemuan') ?>" method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <label class="form-label-nyariin">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control-nyariin" placeholder="mis. Dompet coklat" required>
        <label class="form-label-nyariin">Kategori</label>
        <select name="kategori" class="form-control-nyariin" required>
          <option value="dompet">Dompet</option>
          <option value="kartu_identitas">Kartu Identitas (KTM/KTP)</option>
          <option value="elektronik">Elektronik</option>
          <option value="alat_tulis">Alat Tulis</option>
          <option value="pakaian">Pakaian</option>
          <option value="kunci">Kunci</option>
          <option value="lainnya">Lainnya</option>
        </select>
        <label class="form-label-nyariin">Ciri-ciri Barang</label>
        <textarea name="ciri_ciri" class="form-control-nyariin" rows="3" placeholder="Warna, merek, kondisi barang"></textarea>
        <label class="form-label-nyariin">Lokasi Ditemukan</label>
        <input type="text" name="lokasi" class="form-control-nyariin" placeholder="mis. Gedung C lantai 2" required>
        <label class="form-label-nyariin">Waktu Ditemukan</label>
        <input type="datetime-local" name="waktu_temuan" class="form-control-nyariin" required>
        <label class="form-label-nyariin">Foto Barang</label>
        <input type="file" name="foto" accept="image/*" class="form-control-nyariin">
        <button type="submit" class="btn-primary-nyariin w-100 mt-2">Kirim Laporan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-panel">
      <div class="panel-title">Riwayat Laporan Temuan Saya</div>
      <table class="table-modern">
        <thead><tr><th>Barang</th><th>Lokasi</th><th>Waktu Temuan</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($daftarTemuan as $t): ?>
          <tr>
            <td><?= e($t['nama_barang']) ?></td>
            <td><?= e($t['lokasi']) ?></td>
            <td><?= formatTanggalWaktu($t['waktu_temuan']) ?></td>
            <td><?= badgeStatus($t['status']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($daftarTemuan)): ?>
          <tr><td colspan="4" class="empty-state">Belum ada laporan temuan.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
