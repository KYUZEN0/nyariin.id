<div class="row">
  <div class="col-lg-6">
    <div class="card-panel">
      <div class="panel-title">Catat Barang Temuan</div>
      <p class="small text-muted">Gunakan form ini kalau ada warga/pihak luar yang menitipkan barang temuan langsung ke pos satpam, tanpa melapor lewat akun mahasiswa.</p>
      <form action="<?= url('admin/simpanTemuanAdmin') ?>" method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <label class="form-label-nyariin">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control-nyariin" required>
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
        <textarea name="ciri_ciri" class="form-control-nyariin" rows="3"></textarea>
        <label class="form-label-nyariin">Lokasi Ditemukan</label>
        <input type="text" name="lokasi" class="form-control-nyariin" required>
        <label class="form-label-nyariin">Waktu Ditemukan</label>
        <input type="datetime-local" name="waktu_temuan" class="form-control-nyariin" required>
        <label class="form-label-nyariin">Foto Barang</label>
        <input type="file" name="foto" accept="image/*" class="form-control-nyariin">
        <button type="submit" class="btn-primary-nyariin w-100 mt-2">Simpan</button>
      </form>
    </div>
  </div>
</div>
