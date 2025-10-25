<?php
// core/Controller.php
class Controller {
    protected function view(string $path, array $data = []): void {
        extract($data);
        $view = __DIR__ . '/../app/views/' . $path . '.php';
        if (file_exists($view)) {
            require __DIR__ . '/../app/views/_layout_header.php';
            require $view;
            require __DIR__ . '/../app/views/_layout_footer.php';
        } else {
            http_response_code(404);
            echo "Vista no encontrada: {$path}";
        }
    }
    protected function redirect(string $path): void {
        $base = rtrim($_ENV['BASE_URL'] ?? 'http://localhost/envios_mc/public/', '/') . '/';
        header('Location: ' . $base . ltrim($path, '/'));
        exit;
    }
    protected function isPost(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
    protected function csrf(): string {
        if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
        return $_SESSION['csrf'];
    }
    protected function checkCsrf(): void {
        if ($this->isPost()) {
            $t = $_POST['csrf'] ?? '';
            if (!hash_equals($_SESSION['csrf'] ?? '', $t)) {
                http_response_code(419);
                exit('CSRF token inválido');
            }
        }
    }
}
