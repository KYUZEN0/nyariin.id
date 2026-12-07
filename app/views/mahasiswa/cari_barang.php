<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <form method="GET" class="d-flex gap-2">
    <input type="hidden" name="route" value="mahasiswa/cari-barang">
    <input type="text" name="q" value="<?= e($keyword ?? '') ?>" class="form-control-nyariin" style="margin-bottom:0; width:280px;" placeholder="Cari nama barang, lokasi, atau kategori">
    <button class="btn btn-outline-secondary btn-sm">Cari</button>
  </form>
</div>

<div class="row g-3">
  <?php foreach ($daftarTemuan as $t): ?>
    <div class="col-lg-4 col-md-6">
      <div class="card-panel h-100 d-flex flex-column">
        <?php if ($t['foto']): ?>
          <img src="<?= BASE_URL ?>/uploads/barang/<?= e($t['foto']) ?>" alt="<?= e($t['nama_barang']) ?>" style="width:100%; height:170px; object-fit:cover; border-radius:10px; margin-bottom:14px;">
        <?php else: ?>
          <div style="width:100%; height:170px; background:var(--surface-alt); border:1px solid var(--border); border-radius:10px; margin-bottom:14px; display:grid; place-items:center; color:var(--faint);">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
            </svg>
          </div>
        <?php endif; ?>
        <strong style="font-size:15px;"><?= e($t['nama_barang']) ?></strong>
        <span class="badge bg-light text-dark my-2" style="width:fit-content;"><?= labelKategori($t['kategori']) ?></span>
        <p class="small text-muted mb-1"><?= e($t['lokasi']) ?></p>
        <p class="small text-muted mb-3">Ditemukan <?= formatTanggal($t['waktu_temuan']) ?></p>
        <a href="<?= url('mahasiswa/ajukan-klaim/' . $t['id_lt']) ?>" class="btn-primary-nyariin btn-sm mt-auto">Ini Barang Saya</a>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($daftarTemuan)): ?>
    <div class="col-12"><p class="empty-state">Tidak ada barang temuan yang cocok.</p></div>
  <?php endif; ?>
</div>
