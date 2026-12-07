<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <p class="text-muted mb-0 small">Verifikasi pendaftaran baru, lalu aktifkan atau nonaktifkan akun mahasiswa.</p>
  <form action="<?= url('admin/akun') ?>" method="GET" class="d-flex flex-wrap gap-2">
    <input type="hidden" name="route" value="admin/akun">
    <input type="text" name="q" value="<?= e($keyword) ?>" class="form-control-nyariin" style="width:220px; margin-bottom:0;" placeholder="Cari NIM, nama, atau email">
    <select name="status" class="form-control-nyariin" style="width:180px; margin-bottom:0;">
      <option value="">Semua status</option>
      <option value="menunggu" <?= $statusFilter === 'menunggu' ? 'selected' : '' ?>>Menunggu verifikasi</option>
      <option value="aktif" <?= $statusFilter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
      <option value="nonaktif" <?= $statusFilter === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
    </select>
    <button type="submit" class="btn-primary-nyariin">Cari</button>
  </form>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Total Mahasiswa</span>
        <span class="trend-pill trend-flat">Akun</span>
      </div>
      <div class="stat-value tabular"><?= (int) $totalAkun ?></div>
      <div class="stat-sub">Seluruh akun mahasiswa terdaftar</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Menunggu Verifikasi</span>
        <?php if ($totalMenunggu > 0): ?><span class="trend-pill trend-down">Perlu aksi</span><?php else: ?><span class="trend-pill trend-flat">Aman</span><?php endif; ?>
      </div>
      <div class="stat-value tabular"><?= (int) $totalMenunggu ?></div>
      <div class="stat-sub">Belum bisa masuk sebelum disetujui</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Mahasiswa Aktif</span>
        <span class="trend-pill trend-up">Bisa masuk</span>
      </div>
      <div class="stat-value tabular"><?= (int) $totalAktif ?></div>
      <div class="stat-sub">Sudah diverifikasi admin</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-label">Mahasiswa Nonaktif</span>
        <span class="trend-pill trend-flat">Ditangguhkan</span>
      </div>
      <div class="stat-value tabular"><?= (int) $totalNonaktif ?></div>
      <div class="stat-sub">Akses masuk diblokir</div>
    </div>
  </div>
</div>

<div class="card-panel">
  <div class="panel-head">
    <div>
      <div class="panel-title">Daftar akun mahasiswa</div>
      <div class="panel-sub">Urut dari pendaftaran terbaru</div>
    </div>
  </div>
  <table class="table-modern">
    <thead><tr><th>Mahasiswa</th><th>Kontak</th><th>Terdaftar</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftarAkun as $a): ?>
      <tr>
        <td>
          <div><?= e($a['nama_lengkap']) ?></div>
          <div class="text-muted small tabular"><?= e($a['nim']) ?></div>
        </td>
        <td>
          <div><?= e($a['email'] ?: '-') ?></div>
          <div class="text-muted small"><?= e($a['no_hp'] ?: 'Belum ada No. HP') ?></div>
        </td>
        <td class="text-muted small"><?= formatTanggal($a['created_at']) ?></td>
        <td><?= badgeStatus($a['status']) ?></td>
        <td>
          <div class="d-flex gap-2" style="white-space:nowrap;">
            <?php if ($a['status'] === 'menunggu'): ?>
              <form action="<?= url('admin/verifikasi-akun/' . (int) $a['id_mahasiswa']) ?>" method="POST">
                <?= csrfField() ?>
                <button type="submit" class="btn-primary-nyariin btn-sm">Verifikasi</button>
              </form>
            <?php elseif ($a['status'] === 'aktif'): ?>
              <form action="<?= url('admin/ubah-status-akun/' . (int) $a['id_mahasiswa']) ?>" method="POST" onsubmit="return confirm('Nonaktifkan akun ini? Mahasiswa tidak bisa masuk sampai diaktifkan kembali.');">
                <?= csrfField() ?>
                <input type="hidden" name="status" value="nonaktif">
                <button type="submit" class="btn-soft btn-sm">Nonaktifkan</button>
              </form>
            <?php else: ?>
              <form action="<?= url('admin/ubah-status-akun/' . (int) $a['id_mahasiswa']) ?>" method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="status" value="aktif">
                <button type="submit" class="btn-primary-nyariin btn-sm">Aktifkan</button>
              </form>
            <?php endif; ?>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarAkun)): ?>
      <tr><td colspan="5" class="empty-state">Tidak ada akun yang cocok dengan pencarian.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="card-panel mt-3">
  <div class="panel-head">
    <div>
      <div class="panel-title">Akun Satpam / Petugas OB</div>
      <div class="panel-sub">Hanya bisa masuk dan mencatat barang temuan</div>
    </div>
    <button type="button" class="btn-primary-nyariin btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSatpam">+ Tambah Akun</button>
  </div>
  <table class="table-modern">
    <thead><tr><th>Petugas</th><th>Jabatan</th><th>Terdaftar</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftarSatpam as $s): ?>
      <tr>
        <td>
          <div><?= e($s['nama_lengkap']) ?></div>
          <div class="text-muted small">@<?= e($s['username']) ?></div>
        </td>
        <td><?= e($s['jabatan']) ?></td>
        <td class="text-muted small"><?= formatTanggal($s['created_at']) ?></td>
        <td><?= badgeStatus($s['status']) ?></td>
        <td>
          <?php if ($s['status'] === 'aktif'): ?>
            <form action="<?= url('admin/ubah-status-satpam/' . (int) $s['id_admin']) ?>" method="POST" onsubmit="return confirm('Nonaktifkan akun petugas ini? Mereka tidak bisa masuk sampai diaktifkan kembali.');">
              <?= csrfField() ?>
              <input type="hidden" name="status" value="nonaktif">
              <button type="submit" class="btn-soft btn-sm">Nonaktifkan</button>
            </form>
          <?php else: ?>
            <form action="<?= url('admin/ubah-status-satpam/' . (int) $s['id_admin']) ?>" method="POST">
              <?= csrfField() ?>
              <input type="hidden" name="status" value="aktif">
              <button type="submit" class="btn-primary-nyariin btn-sm">Aktifkan</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($daftarSatpam)): ?>
      <tr><td colspan="5" class="empty-state">Belum ada akun satpam/petugas.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="modalTambahSatpam" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="<?= url('admin/tambahAkunSatpam') ?>" method="POST">
      <?= csrfField() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah Akun Satpam / Petugas OB</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label-nyariin" for="s_username">Username</label>
        <input type="text" id="s_username" name="username" class="form-control-nyariin" required>

        <label class="form-label-nyariin" for="s_nama">Nama Lengkap</label>
        <input type="text" id="s_nama" name="nama_lengkap" class="form-control-nyariin" required>

        <label class="form-label-nyariin" for="s_jabatan">Jabatan</label>
        <select id="s_jabatan" name="jabatan" class="form-control-nyariin" required>
          <option value="Satpam">Satpam</option>
          <option value="Petugas OB">Petugas OB</option>
        </select>

        <label class="form-label-nyariin" for="s_password">Kata Sandi</label>
        <input type="password" id="s_password" name="password" class="form-control-nyariin" minlength="6" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn-primary-nyariin">Buat Akun</button>
      </div>
    </form>
  </div>
</div>
