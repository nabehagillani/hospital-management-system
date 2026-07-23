<?php
/**
 * Controller (Abstract Base)
 * ----------------------------------------------------------------
 * Provides view rendering, redirects and role-guarding helpers
 * that every feature controller (AdminController, AuthController,
 * ...) inherits.
 */
abstract class Controller
{
    /**
     * Render a view file inside the shared layout.
     *
     * @param string $view   dot notation, e.g. "admin.dashboard" => views/admin/dashboard.php
     * @param array  $data   variables extracted into the view's scope
     * @param string|null $layout  layout file (without .php) or null for none
     */
    protected function view(string $view, array $data = [], ?string $layout = 'layouts.app'): void
    {
        extract($data);
        $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("View not found: {$view}");
        }

        if ($layout === null) {
            require $viewFile;
            return;
        }

        $layoutFile = ROOT_PATH . '/views/' . str_replace('.', '/', $layout) . '.php';
        // The layout is responsible for requiring $viewFile via $content.
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require $layoutFile;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
        exit;
    }

    protected function back(): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? APP_URL;
        header('Location: ' . $ref);
        exit;
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function flash(string $key, string $message = null)
    {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return null;
        }
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /** Abort the request unless the logged-in user has one of the given roles. */
    protected function requireRole(array $roles): void
    {
        Auth::requireRole($roles);
    }
}
