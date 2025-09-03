<?php

namespace Core;

class Controller
{
    protected function view(string $viewPath, array $data = []): void
    {
        try {
            extract($data, EXTR_SKIP);
            $viewFile = __DIR__ . '/../views/pages/' . $viewPath . '.php';
            $layoutFile = __DIR__ . '/../views/layouts/main.php';
            
            if (!file_exists($viewFile)) {
                throw new \Exception("View file not found: {$viewFile}");
            }
            
            if (!file_exists($layoutFile)) {
                throw new \Exception("Layout file not found: {$layoutFile}");
            }
            
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            
            if ($content === false) {
                throw new \Exception("Failed to get view content");
            }
            
            // Set the base URL for assets
            $baseUrl = '/nova-app/public';
            
            require $layoutFile;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo "Internal Server Error: " . $e->getMessage();
        }
    }
}
