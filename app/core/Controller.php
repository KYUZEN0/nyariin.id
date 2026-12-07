<?php
class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'main')
    {
        extract($data);
        $viewPath = __DIR__ . "/../views/{$view}.php";
        if (!file_exists($viewPath)) {
            die("View tidak ditemukan: {$view}");
        }

        if ($layout) {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            require __DIR__ . "/../views/layouts/{$layout}.php";
        } else {
            require $viewPath;
        }
    }

    protected function model(string $model)
    {
        require_once __DIR__ . "/../models/{$model}.php";
        return new $model();
    }

    protected function json(array $data, int $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path)
    {
        header('Location: ' . BASE_URL . '/index.php?route=' . ltrim($path, '/'));
        exit;
    }

    protected function requireMahasiswa()
    {
        if (!isset($_SESSION['mahasiswa_id'])) {
            $this->redirect('auth/login');
        }
    }

    protected function requireAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('auth/login');
        }
    }

    protected function requireAdminRole()
    {
        if (($_SESSION['role'] ?? '') === 'admin') return;
        $this->redirect(($_SESSION['role'] ?? '') === 'satpam' ? 'admin/tambah-temuan' : 'auth/login');
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
