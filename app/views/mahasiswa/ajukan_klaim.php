<div class="row g-3">
  <div class="col-lg-5">
    <div class="card-panel">
      <div class="panel-title">Detail Barang Temuan</div>
      <?php if ($lt['foto']): ?>
        <img src="<?= BASE_URL ?>/uploads/barang/<?= e($lt['foto']) ?>" style="width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:14px;">
      <?php endif; ?>
      <table class="table-modern">
        <tr><td>Nama Barang</td><td><strong><?= e($lt['nama_barang']) ?></strong></td></tr>
        <tr><td>Kategori</td><td><?= labelKategori($lt['kategori']) ?></td></tr>
        <tr><td>Lokasi Ditemukan</td><td><?= e($lt['lokasi']) ?></td></tr>
        <tr><td>Waktu Ditemukan</td><td><?= formatTanggalWaktu($lt['waktu_temuan']) ?></td></tr>
        <tr><td>Ciri-ciri (dari penemu)</td><td class="small text-muted"><?= e($lt['ciri_ciri'] ?: '-') ?></td></tr>
      </table>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-panel">
      <div class="panel-title">Ajukan Klaim Kepemilikan</div>
      <p class="small text-muted">Jelaskan ciri detail barang ini yang hanya diketahui pemilik aslinya (misalnya isi di dalamnya, goresan khusus, nomor seri, dll). Ini dipakai admin untuk memverifikasi kalau barang ini benar milikmu.</p>
      <form action="<?= url('mahasiswa/simpanKlaim') ?>" method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="id_lt" value="<?= (int)$lt['id_lt'] ?>">
        <label class="form-label-nyariin">Bukti Kepemilikan</label>
        <textarea name="bukti_klaim" class="form-control-nyariin" rows="6" placeholder="Contoh: Di dalam dompet ada KTM atas nama saya dan kartu ATM BNI, ada goresan kecil di sisi kanan..." required></textarea>
        <button type="submit" class="btn-primary-nyariin w-100 mt-2">Kirim Klaim</button>
      </form>
    </div>
  </div>
</div>
