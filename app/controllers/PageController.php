<?php
require_once __DIR__ . '/../core/Controller.php';

class PageController extends Controller
{
    public function beranda()
    {
        if (isset($_SESSION['mahasiswa_id'])) $this->redirect('mahasiswa/dashboard');
        if (isset($_SESSION['admin_id'])) $this->redirect('admin/dashboard');

        $ltModel = $this->model('LaporanTemuan');
        $mhsModel = $this->model('Mahasiswa');

        $this->view('page/beranda', [
            'title' => 'Beranda',
            'totalDikembalikan' => $ltModel->countByStatus('dikembalikan'),
            'totalMahasiswa' => count($mhsModel->all()),
            'temuanTerbaru' => array_slice($ltModel->getBelumDiklaim(), 0, 4),
        ], null);
    }
}
