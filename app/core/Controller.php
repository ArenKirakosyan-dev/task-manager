<?php

namespace App\Core;

/**
 * Base Controller
 *
 * Provides shared helper methods for all controllers:
 * view rendering, redirects and authentication checks.
 */
abstract class Controller
{
    /**
     * Render a view file with optional data.
     *
     * @param string $view Path relative to app/views, without extension (e.g. 'tasks/index')
     * @param array  $data Data made available to the view as variables
     */
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = ROOT_PATH . '/app/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        require ROOT_PATH . '/app/views/partials/header.php';
        require $viewFile;
        require ROOT_PATH . '/app/views/partials/footer.php';
    }

    /**
     * Render a view without the shared header/footer (e.g. auth pages).
     */
    protected function viewRaw(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = ROOT_PATH . '/app/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        require $viewFile;
    }

    /**
     * Redirect to a given path and stop execution.
     */
    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    /**
     * Ensure the user is authenticated, redirect to login otherwise.
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Get the currently authenticated user's ID, or null.
     */
    protected function currentUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Validate that the request method matches the expected one.
     */
    protected function requireMethod(string $method): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== $method) {
            http_response_code(405);
            exit('Method Not Allowed');
        }
    }

    /**
     * Verify CSRF token from POST data.
     */
    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }
    }

    /**
     * Generate (or reuse) a CSRF token for the current session.
     */
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
