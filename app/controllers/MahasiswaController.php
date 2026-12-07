<?php
require_once __DIR__ . '/../core/Controller.php';

class MahasiswaController extends Controller
{
    private int $idMahasiswa;

    public function __construct()
    {
        $this->requireMahasiswa();
        $this->idMahasiswa = (int) $_SESSION['mahasiswa_id'];
    }

    // ================= DASHBOARD =================
    public function dashboard()
    {
        $lkModel = $this->model('LaporanKehilangan');
        $ltModel = $this->model('LaporanTemuan');
        $klaimModel = $this->model('Klaim');

        $laporanSaya = $lkModel->getByMahasiswa($this->idMahasiswa);
        $temuanSaya = $ltModel->getByMahasiswa($this->idMahasiswa);
        $klaimSaya = $klaimModel->getByMahasiswa($this->idMahasiswa);

        $this->view('mahasiswa/dashboard', [
            'title' => 'Beranda',
            'totalLaporanSaya' => count($laporanSaya),
            'totalTemuanSaya' => count($temuanSaya),
            'totalKlaimMenunggu' => count(array_filter($klaimSaya, fn($k) => $k['status'] === 'menunggu')),
            'laporanTerbaru' => array_slice($laporanSaya, 0, 3),
            'temuanBelumDiklaim' => array_slice($ltModel->getBelumDiklaim(), 0, 4),
        ]);
    }

    // ================= LAPOR KEHILANGAN =================
    public function laporKehilangan()
    {
        $this->view('mahasiswa/lapor_kehilangan', [
            'title' => 'Lapor Kehilangan',
            'daftarLaporan' => $this->model('LaporanKehilangan')->getByMahasiswa($this->idMahasiswa),
        ]);
    }

    public function simpanKehilangan()
    {
        if (!$this->isPost()) $this->redirect('mahasiswa/lapor-kehilangan');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari form laporan.');
            $this->redirect('mahasiswa/lapor-kehilangan');
        }

        $fotoNama = $this->uploadFoto('foto', UPLOAD_BARANG, 'lk');

        $this->model('LaporanKehilangan')->insert([
            'id_mahasiswa' => $this->idMahasiswa,
            'nama_barang' => $this->input('nama_barang'),
            'kategori' => $this->input('kategori'),
            'ciri_ciri' => $this->input('ciri_ciri'),
            'lokasi' => $this->input('lokasi'),
            'waktu_hilang' => $this->input('waktu_hilang'),
            'foto' => $fotoNama,
            'status' => 'dicari',
        ]);
        setFlash('success', 'Laporan kehilangan berhasil dikirim. Kami akan bantu carikan kecocokannya.');
        $this->redirect('mahasiswa/lapor-kehilangan');
    }

    // ================= LAPOR TEMUAN =================
    public function laporTemuan()
    {
        $this->view('mahasiswa/lapor_temuan', [
            'title' => 'Lapor Temuan',
            'daftarTemuan' => $this->model('LaporanTemuan')->getByMahasiswa($this->idMahasiswa),
        ]);
    }

    public function simpanTemuan()
    {
        if (!$this->isPost()) $this->redirect('mahasiswa/lapor-temuan');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari form temuan.');
            $this->redirect('mahasiswa/lapor-temuan');
        }

        $fotoNama = $this->uploadFoto('foto', UPLOAD_BARANG, 'lt');

        $this->model('LaporanTemuan')->insert([
            'id_mahasiswa' => $this->idMahasiswa,
            'nama_barang' => $this->input('nama_barang'),
            'kategori' => $this->input('kategori'),
            'ciri_ciri' => $this->input('ciri_ciri'),
            'lokasi' => $this->input('lokasi'),
            'waktu_temuan' => $this->input('waktu_temuan'),
            'foto' => $fotoNama,
            'status' => 'belum_diklaim',
        ]);
        setFlash('success', 'Terima kasih! Laporan temuan berhasil dicatat, semoga cepat ketemu pemiliknya.');
        $this->redirect('mahasiswa/lapor-temuan');
    }

    // ================= CARI & AJUKAN KLAIM =================
    public function cariBarang()
    {
        $keyword = $this->input('q');
        $ltModel = $this->model('LaporanTemuan');
        $daftar = $ltModel->getBelumDiklaim();

        if ($keyword) {
            $daftar = array_filter($daftar, fn($t) =>
                stripos($t['nama_barang'], $keyword) !== false ||
                stripos($t['lokasi'], $keyword) !== false ||
                stripos(labelKategori($t['kategori']), $keyword) !== false
            );
        }

        $this->view('mahasiswa/cari_barang', ['title' => 'Cari Barang Temuan', 'daftarTemuan' => $daftar, 'keyword' => $keyword]);
    }

    public function ajukanKlaim($idLt)
    {
        $lt = $this->model('LaporanTemuan')->find($idLt);
        if (!$lt || $lt['status'] !== 'belum_diklaim') {
            setFlash('danger', 'Barang ini sudah tidak bisa diklaim.');
            $this->redirect('mahasiswa/cari-barang');
        }
        $this->view('mahasiswa/ajukan_klaim', ['title' => 'Ajukan Klaim', 'lt' => $lt]);
    }

    public function simpanKlaim()
    {
        if (!$this->isPost()) $this->redirect('mahasiswa/cari-barang');

        if (!csrfVerify()) {
            setFlash('danger', 'Permintaan tidak valid. Silakan ulangi dari halaman klaim.');
            $this->redirect('mahasiswa/cari-barang');
        }

        $idLt = $this->input('id_lt');
        $klaimModel = $this->model('Klaim');
        $ltModel = $this->model('LaporanTemuan');

        $lt = $ltModel->find($idLt);
        if (!$lt || $lt['status'] !== 'belum_diklaim') {
            setFlash('danger', 'Barang ini sudah tidak tersedia untuk diklaim.');
            $this->redirect('mahasiswa/cari-barang');
        }

        $klaimModel->insert([
            'id_lt' => $idLt,
            'id_mahasiswa' => $this->idMahasiswa,
            'bukti_klaim' => $this->input('bukti_klaim'),
            'status' => 'menunggu',
        ]);
        // Kunci status barang begitu ada klaim diajukan, supaya tidak diklaim ganda oleh orang lain
        $ltModel->update($idLt, ['status' => 'diklaim']);

        setFlash('success', 'Klaim berhasil diajukan. Admin akan memverifikasi bukti kepemilikan Anda.');
        $this->redirect('mahasiswa/status');
    }

    // ================= STATUS =================
    public function status()
    {
        $this->view('mahasiswa/status', [
            'title' => 'Status Laporan Saya',
            'daftarKehilangan' => $this->model('LaporanKehilangan')->getByMahasiswa($this->idMahasiswa),
            'daftarTemuan' => $this->model('LaporanTemuan')->getByMahasiswa($this->idMahasiswa),
            'daftarKlaim' => $this->model('Klaim')->getByMahasiswa($this->idMahasiswa),
        ]);
    }

    private function uploadFoto(string $field, string $targetDir, string $prefix): ?string
    {
        if (empty($_FILES[$field]['name'])) return null;
        $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
        $nama = $prefix . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
        move_uploaded_file($_FILES[$field]['tmp_name'], $targetDir . $nama);
        return $nama;
    }
}
