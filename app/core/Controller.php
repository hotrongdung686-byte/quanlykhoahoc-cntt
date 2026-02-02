<?php
abstract class Controller
{
    protected function view($viewName, $data = [])
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../views/' . $viewName . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }
}
