<?php

namespace CoreOld;

class Controller
{
    public function view(string $view, array $data = [], string $layout = 'layouts/base'): string
    {
        $viewPath = __DIR__ . "/../app/Views/" . str_replace('.', '/', $view) . ".php";
        
        if (!file_exists($viewPath)) {
            return "View file '$view' not found at: $viewPath";
        }

        // Extract data to make variables available in view
        extract($data);
        
        // Check if layout is specified in data
        $layoutToUse = $data['layout'] ?? $layout;
        
        // Start output buffering for view content
        ob_start();
        require_once $viewPath;
        $content = ob_get_clean();

        // If layout is specified, wrap content in layout
        if ($layoutToUse) {
            $layoutPath = __DIR__ . "/../app/Views/" . str_replace('.', '/', $layoutToUse) . ".php";
            
            if (file_exists($layoutPath)) {
                ob_start();
                require_once $layoutPath;
                return ob_get_clean();
            }
        }
        
        return $content;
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

    protected function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
