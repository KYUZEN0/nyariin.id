<?php
class Router
{
    public static function dispatch()
    {
        $route = $_GET['route'] ?? '';
        $route = trim($route, '/') === '' ? 'page/beranda' : $route;
        $segments = explode('/', trim($route, '/'));

        $controllerName = ucfirst($segments[0] ?? 'page') . 'Controller';
        $methodRaw = $segments[1] ?? 'index';
        // Konversi kebab-case (mis. lapor-kehilangan) jadi camelCase (laporKehilangan)
        $method = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $methodRaw))));
        $params = array_slice($segments, 2);

        $controllerFile = __DIR__ . "/../controllers/{$controllerName}.php";

        if (!file_exists($controllerFile)) {
            self::notFound();
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            self::notFound();
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            self::notFound();
        }

        call_user_func_array([$controller, $method], $params);
    }

    private static function notFound()
    {
        http_response_code(404);
        echo "404 - Halaman tidak ditemukan.";
        exit;
    }
}
