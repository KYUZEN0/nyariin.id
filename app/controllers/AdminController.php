<?php
require_once __DIR__ . '/../core/Controller.php';

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    // ================= DASHBOARD =================
    public function dashboard()
    {
        $this->requireAdminRole();
        $lkModel = $this->model('LaporanKehilangan');
        $ltModel = $this->model('LaporanTemuan');
        $klaimModel = $this->model('Klaim');

        $this->view('admin/dashboard', [
            'title' => 'Dashboard',
            'totalDicari' => $lkModel->countByStatus('dicari'),
            'totalSelesaiLk' => $lkModel->countByStatus('selesai'),
            'totalBelumDiklaim' => $ltModel->countByStatus('belum_diklaim'),
            'totalDikembalikan' => $ltModel->countByStatus('dikembalikan'),
            'klaimMenunggu' => $klaimModel->countMenunggu(),
            'trendKehilangan' => $lkModel->trendMingguan(),
            'trendTemuan' => $ltModel->trendMingguan(),
            'laporanTerbaru' => array_slice($lkModel->getAllWithPelapor(), 0, 5),
            'temuanTerbaru' => array_slice($ltModel->getAllWithPelapor(), 0, 5),
        ]);
    }

    // ================= KELOLA LAPORAN KEHILANGAN =================
    public function laporanKehilangan()
    {
        $this->requireAdminRole();
        $this->view('admin/laporan_kehilangan', [
            'title' => 'Laporan Kehilangan',
            'daftarLaporan' => $this->model('LaporanKehilangan')->getAllWithPelapor(),
        ]);
    }

    public function tandaiSelesaiKehilangan($id)
    {
        $this->requireAdminRole();
        if (!$this->isPost() || !csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman laporan.');
            $this->redirect('admin/laporan-kehilangan');
        }
        $this->model('LaporanKehilangan')->update($id, ['status' => 'selesai']);
        setFlash('success', 'Laporan kehilangan ditandai selesai.');
        $this->redirect('admin/laporan-kehilangan');
    }

    // ================= KELOLA LAPORAN TEMUAN =================
    public function laporanTemuan()
    {
        $this->requireAdminRole();
        $this->view('admin/laporan_temuan', [
            'title' => 'Laporan Temuan',
            'daftarTemuan' => $this->model('LaporanTemuan')->getAllWithPelapor(),
        ]);
    }

    public function tambahTemuan()
    {
        $title = ($_SESSION['role'] ?? '') === 'satpam' ? 'Lapor Temuan' : 'Catat Temuan Baru';
        $this->view('admin/tambah_temuan', ['title' => $title]);
    }

    public function simpanTemuanAdmin()
    {
        if (!$this->isPost()) $this->redirect('admin/laporan-temuan');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari form temuan.');
            $this->redirect(($_SESSION['role'] ?? '') === 'satpam' ? 'admin/tambah-temuan' : 'admin/laporan-temuan');
        }

        $fotoNama = null;
        if (!empty($_FILES['foto']['name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $fotoNama = 'lt_admin_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], UPLOAD_BARANG . $fotoNama);
        }

        $this->model('LaporanTemuan')->insert([
            'id_admin' => $_SESSION['admin_id'],
            'nama_barang' => $this->input('nama_barang'),
            'kategori' => $this->input('kategori'),
            'ciri_ciri' => $this->input('ciri_ciri'),
            'lokasi' => $this->input('lokasi'),
            'waktu_temuan' => $this->input('waktu_temuan'),
            'foto' => $fotoNama,
            'status' => 'belum_diklaim',
        ]);
        setFlash('success', 'Barang temuan berhasil dicatat.');
        $this->redirect(($_SESSION['role'] ?? '') === 'satpam' ? 'admin/tambah-temuan' : 'admin/laporan-temuan');
    }

    // ================= VERIFIKASI KLAIM =================
    public function klaim()
    {
        $this->requireAdminRole();
        $this->view('admin/klaim', [
            'title' => 'Verifikasi Klaim',
            'daftarKlaim' => $this->model('Klaim')->getAllWithDetail(),
        ]);
    }

    public function prosesKlaim()
    {
        $this->requireAdminRole();
        if (!$this->isPost()) $this->redirect('admin/klaim');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari daftar klaim.');
            $this->redirect('admin/klaim');
        }

        $idKlaim = $this->input('id_klaim');
        $keputusan = $this->input('keputusan'); // disetujui / ditolak
        $catatan = $this->input('catatan_admin');
        $klaimModel = $this->model('Klaim');
        $ltModel = $this->model('LaporanTemuan');

        if (!in_array($keputusan, ['disetujui', 'ditolak'], true)) {
            setFlash('danger', 'Keputusan tidak valid. Silakan pilih setujui atau tolak.');
            $this->redirect('admin/klaim');
        }

        $klaim = $klaimModel->find($idKlaim);
        if (!$klaim) {
            setFlash('danger', 'Klaim tidak ditemukan.');
            $this->redirect('admin/klaim');
        }

        if ($klaim['status'] !== 'menunggu') {
            setFlash('danger', 'Klaim ini sudah diproses sebelumnya.');
            $this->redirect('admin/klaim');
        }

        $klaimModel->update($idKlaim, [
            'status' => $keputusan,
            'catatan_admin' => $catatan,
            'diproses_oleh' => $_SESSION['admin_id'],
        ]);

        if ($keputusan === 'disetujui') {
            $ltModel->update($klaim['id_lt'], ['status' => 'dikembalikan']);
            setFlash('success', 'Klaim disetujui. Barang ditandai sudah dikembalikan ke pemilik.');
        } else {
            // Kalau ditolak, barang kembali berstatus belum diklaim supaya bisa diklaim orang lain
            $ltModel->update($klaim['id_lt'], ['status' => 'belum_diklaim']);
            setFlash('success', 'Klaim ditolak. Status barang dikembalikan menjadi belum diklaim.');
        }

        $this->redirect('admin/klaim');
    }

    // ================= KELOLA AKUN =================
    public function akun()
    {
        $this->requireAdminRole();
        $keyword = $this->input('q', '');
        $keyword = is_string($keyword) ? trim($keyword) : '';
        $status = $this->input('status', '');
        $status = is_string($status) ? $status : '';
        if (!in_array($status, ['menunggu', 'aktif', 'nonaktif'], true)) {
            $status = '';
        }

        $mhsModel = $this->model('Mahasiswa');
        $this->view('admin/akun', [
            'title' => 'Kelola Akun',
            'daftarAkun' => $mhsModel->cariAkun($keyword, $status),
            'keyword' => $keyword,
            'statusFilter' => $status,
            'totalAkun' => $mhsModel->count(),
            'totalMenunggu' => $mhsModel->countByStatus('menunggu'),
            'totalAktif' => $mhsModel->countByStatus('aktif'),
            'totalNonaktif' => $mhsModel->countByStatus('nonaktif'),
            'daftarSatpam' => $this->model('Admin')->where('role', 'satpam', 'nama_lengkap ASC'),
        ]);
    }

    public function verifikasiAkun($id = null)
    {
        $this->requireAdminRole();
        if (!$this->isPost() || !$id) $this->redirect('admin/akun');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman kelola akun.');
            $this->redirect('admin/akun');
        }

        $mhsModel = $this->model('Mahasiswa');
        $akun = $mhsModel->find((int) $id);
        if (!$akun) {
            setFlash('danger', 'Akun tidak ditemukan.');
            $this->redirect('admin/akun');
        }

        $mhsModel->update($akun['id_mahasiswa'], ['status' => 'aktif']);
        setFlash('success', 'Akun ' . $akun['nama_lengkap'] . ' berhasil diverifikasi dan sudah aktif.');
        $this->redirect('admin/akun');
    }

    public function ubahStatusAkun($id = null)
    {
        $this->requireAdminRole();
        if (!$this->isPost() || !$id) $this->redirect('admin/akun');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman kelola akun.');
            $this->redirect('admin/akun');
        }

        $status = $this->input('status');
        if (!is_string($status) || !in_array($status, ['aktif', 'nonaktif'], true)) {
            setFlash('danger', 'Status akun tidak valid.');
            $this->redirect('admin/akun');
        }

        $mhsModel = $this->model('Mahasiswa');
        $akun = $mhsModel->find((int) $id);
        if (!$akun) {
            setFlash('danger', 'Akun tidak ditemukan.');
            $this->redirect('admin/akun');
        }

        $mhsModel->update($akun['id_mahasiswa'], ['status' => $status]);
        setFlash(
            'success',
            $status === 'aktif'
                ? 'Akun ' . $akun['nama_lengkap'] . ' diaktifkan kembali.'
                : 'Akun ' . $akun['nama_lengkap'] . ' dinonaktifkan.'
        );
        $this->redirect('admin/akun');
    }

    public function tambahAkunSatpam()
    {
        $this->requireAdminRole();
        if (!$this->isPost()) $this->redirect('admin/akun');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman kelola akun.');
            $this->redirect('admin/akun');
        }

        $username = $this->input('username');
        $nama = $this->input('nama_lengkap');
        $jabatan = $this->input('jabatan');
        $password = $this->input('password');

        $username = is_string($username) ? trim($username) : '';
        $nama = is_string($nama) ? trim($nama) : '';
        $jabatan = is_string($jabatan) ? $jabatan : '';
        $password = is_string($password) ? $password : '';

        if ($username === '' || $nama === '' || strlen($password) < 6) {
            setFlash('danger', 'Lengkapi username, nama, dan kata sandi minimal 6 karakter.');
            $this->redirect('admin/akun');
        }
        if (!in_array($jabatan, ['Satpam', 'Petugas OB'], true)) {
            $jabatan = 'Satpam';
        }

        $adminModel = $this->model('Admin');
        if ($adminModel->findByUsername($username)) {
            setFlash('danger', 'Username sudah dipakai. Pilih username lain.');
            $this->redirect('admin/akun');
        }

        $adminModel->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'nama_lengkap' => $nama,
            'jabatan' => $jabatan,
            'role' => 'satpam',
            'status' => 'aktif',
        ]);
        setFlash('success', 'Akun ' . $nama . ' berhasil dibuat dan bisa langsung dipakai untuk lapor temuan.');
        $this->redirect('admin/akun');
    }

    public function ubahStatusSatpam($id = null)
    {
        $this->requireAdminRole();
        if (!$this->isPost() || !$id) $this->redirect('admin/akun');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman kelola akun.');
            $this->redirect('admin/akun');
        }

        $status = $this->input('status');
        if (!is_string($status) || !in_array($status, ['aktif', 'nonaktif'], true)) {
            setFlash('danger', 'Status akun tidak valid.');
            $this->redirect('admin/akun');
        }

        $adminModel = $this->model('Admin');
        $akun = $adminModel->find((int) $id);
        if (!$akun || $akun['role'] !== 'satpam') {
            setFlash('danger', 'Akun satpam/petugas tidak ditemukan.');
            $this->redirect('admin/akun');
        }

        $adminModel->update($akun['id_admin'], ['status' => $status]);
        setFlash(
            'success',
            $status === 'aktif'
                ? 'Akun ' . $akun['nama_lengkap'] . ' diaktifkan kembali.'
                : 'Akun ' . $akun['nama_lengkap'] . ' dinonaktifkan.'
        );
        $this->redirect('admin/akun');
    }
}
