<?php

namespace Core;

class Controller
{
    public function view(string $view, array $data = []): string
    {
        $viewPath = "../app/Views/" . str_replace('.', '/', $view) . ".php";
        
        if (!file_exists($viewPath)) {
            return "View file '$view' not found at: $viewPath";
        }

        // Extract data to make variables available in view
        extract($data);
        
        // Start output buffering
        ob_start();
        require_once $viewPath;
        return ob_get_clean();
    }

    public function redirect(string $url, int $statusCode = 302): void
    {
        if (!headers_sent()) {
            header("Location: $url", true, $statusCode);
        } else {
            echo "<script>window.location.href='$url';</script>";
        }
        exit;
    }
}
