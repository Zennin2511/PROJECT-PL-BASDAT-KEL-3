<?php
/**
 * Base Controller
 */
class Controller
{
    public function view(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(404);
            echo "View tidak ditemukan: " . htmlspecialchars($view);
            return;
        }
        require $viewPath;
    }

    public function model(string $model): object
    {
        $modelPath = __DIR__ . '/../models/' . $model . '.php';
        require_once $modelPath;
        return new $model();
    }

    public function redirect(string $path): void
    {
        $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
        header('Location: ' . $url);
        exit;
    }

    public function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    public function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    public function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function isAdmin(): bool
    {
        return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
    }

    public function requireLogin(): void
    {
        if (!$this->currentUser()) {
            $this->redirect('auth/login');
        }
    }

    public function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            $this->setFlash('error', 'Silakan login sebagai Admin untuk mengakses Dashboard.');
            $this->redirect('auth/login/admin');
        }
    }
}
