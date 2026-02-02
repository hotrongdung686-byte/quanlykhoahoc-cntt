<?php

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function loginForm()
    {
        $this->view('auth/login');
    }

    public function loginProcess()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            if (!$user['is_active']) {
                $this->view('auth/login', ['error' => 'Tài khoản bị khóa']);
                return;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            $redirect = $_GET['redirect'] ?? 'home';
            header("Location: " . BASE_URL . $redirect);
            exit;
        }

        $this->view('auth/login', ['error' => 'Email hoặc mật khẩu sai']);
    }

    public function registerForm()
    {
        $this->view('auth/register');
    }

    public function registerProcess()
    {
        $email = trim($_POST['email'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (empty($email) || empty($full_name) || empty($password) || $password !== $confirm) {
            $this->view('auth/register', ['error' => 'Thông tin không hợp lệ hoặc mật khẩu không khớp']);
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Email đã tồn tại']);
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->userModel->pdo->prepare("
            INSERT INTO users (email, full_name, password_hash, role) 
            VALUES (?, ?, ?, 'student')
        ");
        $stmt->execute([$email, $full_name, $hash]);

        $user = $this->userModel->findByEmail($email);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        header("Location: " . BASE_URL . "home");
        exit;
    }

    public function logout()
    {
        session_destroy();
        header("Location: " . BASE_URL . "home");
        exit;
    }
}
