<?php

namespace Core;

class Controller
{
    /**
     * Render a view with optional data and layout.
     *
     * @param string $view The view file to render (e.g., 'auth/login')
     * @param array $data Data to pass to the view
     * @param string|null $layout The layout file to wrap the view in
     * @return string
     */
    public function view(string $view, array $data = [], string $layout = 'layouts/main'): string
    {
        // Retrieve and clear flash message
        $flashMessage = $_SESSION['flash_message'] ?? null;
        if (isset($_SESSION['flash_message'])) {
            unset($_SESSION['flash_message']);
        }

        // Pass flash message to the view
        $data['flashMessage'] = $flashMessage;

        $viewPath = "../app/views/" . str_replace('.', '/', $view) . ".php";
        $layoutPath = "../app/views/" . str_replace('.', '/', $layout) . ".php";

        if (!file_exists($viewPath)) {
            return "View file '$view' not found.";
        }

        extract($data);
        ob_start();
        require_once $viewPath;
        $content = ob_get_clean();

        if (file_exists($layoutPath)) {
            ob_start();
            require_once $layoutPath;
            return ob_get_clean();
        }

        return $content;
    }

    /**
     * Redirect to a given URL.
     *
     * @param string $url The URL to redirect to (can be relative or absolute)
     * @param int $statusCode HTTP status code (default 302 for temporary redirect)
     * @param string|null $message Flash message to display after redirect
     * @return void
     */
    public function redirect(string $url, int $statusCode = 302, string $message = null): void
    {
        // Set flash message if provided
        if ($message) {
            $_SESSION['flash_message'] = $message;
        }

        // Convert relative URLs to absolute URLs
        if (!str_starts_with($url, 'http')) {
            $baseUrl = $this->getBaseUrl();
            $url = rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
        }

        // Perform the redirect
        if (!headers_sent()) {
            header("Location: $url", true, $statusCode);
        } else {
            // Fallback to JavaScript if headers are already sent
            echo "<script>window.location.href='$url';</script>";
        }

        // Terminate the script
        exit;
    }

    /**
     * Get the base URL of the application.
     *
     * @return string
     */
    protected function getBaseUrl(): string
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $protocol . $host;
    }
}