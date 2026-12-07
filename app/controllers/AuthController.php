<?php
require_once __DIR__ . '/../core/Controller.php';

class AuthController extends Controller
{
    public function login()
    {
        if (isset($_SESSION['mahasiswa_id'])) $this->redirect('mahasiswa/dashboard');
        if (isset($_SESSION['admin_id'])) {
            $this->redirect(($_SESSION['role'] ?? '') === 'satpam' ? 'admin/tambah-temuan' : 'admin/dashboard');
        }
        $this->view('auth/login', ['title' => 'Masuk'], null);
    }

    public function register()
    {
        if (isset($_SESSION['mahasiswa_id'])) $this->redirect('mahasiswa/dashboard');
        $this->view('auth/register', ['title' => 'Daftar Akun'], null);
    }

    public function prosesRegister()
    {
        if (!$this->isPost()) $this->redirect('auth/register');

        if (!csrfVerify()) {
            setFlash('danger', 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman.');
            $this->redirect('auth/register');
        }

        $mahasiswaModel = $this->model('Mahasiswa');
        $nim = trim($this->input('nim'));

        if ($mahasiswaModel->findByNim($nim)) {
            setFlash('danger', 'NIM ini sudah terdaftar. Silakan login.');
            $this->redirect('auth/register');
        }

        try {
            $mahasiswaModel->insert([
                'nim' => $nim,
                'nama_lengkap' => $this->input('nama_lengkap'),
                'email' => $this->input('email'),
                'no_hp' => $this->input('no_hp'),
                'password' => password_hash($this->input('password'), PASSWORD_BCRYPT),
                'status' => 'menunggu',
            ]);
            setFlash('success', 'Pendaftaran berhasil. Akun Anda menunggu verifikasi admin sebelum bisa masuk.');
            $this->redirect('auth/login');
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal mendaftar. Pastikan NIM valid dan coba lagi.');
            $this->redirect('auth/register');
        }
    }

    public function prosesLogin()
    {
        if (!$this->isPost()) $this->redirect('auth/login');

        if (!csrfVerify()) {
            setFlash('danger', 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman.');
            $this->redirect('auth/login');
        }

        $usernameInput = trim($this->input('username'));
        $password = $this->input('password');

        // Coba cocokkan sebagai admin dulu (role admin sengaja tidak ditampilkan di form)
        $adminModel = $this->model('Admin');
        $admin = $adminModel->findByUsername($usernameInput);

        if ($admin && password_verify($password, $admin['password'])) {
            if ($admin['status'] !== 'aktif') {
                setFlash('danger', 'Akun Anda tidak aktif. Hubungi admin kampus.');
                $this->redirect('auth/login');
            }
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['nama'] = $admin['nama_lengkap'];
            $_SESSION['role'] = $admin['role'] === 'satpam' ? 'satpam' : 'admin';
            $this->redirect($_SESSION['role'] === 'satpam' ? 'admin/tambah-temuan' : 'admin/dashboard');
        }

        // Kalau bukan admin, coba cocokkan sebagai mahasiswa (username = NIM)
        $mahasiswaModel = $this->model('Mahasiswa');
        $mhs = $mahasiswaModel->findByNim($usernameInput);

        if ($mhs && password_verify($password, $mhs['password'])) {
            if ($mhs['status'] === 'menunggu') {
                setFlash('warning', 'Akun Anda masih menunggu verifikasi admin. Silakan coba lagi setelah disetujui.');
                $this->redirect('auth/login');
            }
            if ($mhs['status'] !== 'aktif') {
                setFlash('danger', 'Akun Anda tidak aktif. Hubungi admin kampus.');
                $this->redirect('auth/login');
            }
            $_SESSION['mahasiswa_id'] = $mhs['id_mahasiswa'];
            $_SESSION['nama'] = $mhs['nama_lengkap'];
            $_SESSION['role'] = 'mahasiswa';
            $this->redirect('mahasiswa/dashboard');
        }

        setFlash('danger', 'Username/NIM atau kata sandi salah.');
        $this->redirect('auth/login');
    }

    public function logout()
    {
        if (!$this->isPost() || !csrfVerify()) {
            $this->redirect('auth/login');
        }
        session_destroy();
        session_start();
        setFlash('success', 'Anda telah keluar.');
        $this->redirect('auth/login');
    }
}
