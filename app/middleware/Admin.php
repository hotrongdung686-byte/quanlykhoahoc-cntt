<?php
class Admin extends Middleware
{
    public function handle(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
            return false;
        }

        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);

        if (!$user || $user['role'] !== 'admin') {
            echo "<h1>Bạn không có quyền truy cập khu vực quản trị.</h1>";
            return false;
        }

        return true;
    }
}
