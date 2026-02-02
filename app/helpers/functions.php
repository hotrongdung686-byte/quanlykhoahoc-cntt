<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function createStudentAccountIfNotExists($email, $full_name)
{
    $db = new Database();
    $pdo = $db->connect();

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) return false; // đã tồn tại

    $pass = bin2hex(random_bytes(6)); // pass ngẫu nhiên 12 ký tự
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (email, full_name, password_hash, role) VALUES (?, ?, ?, 'student')");
    $stmt->execute([$email, $full_name, $hash]);

    // Gửi email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(SMTP_USER, 'Học CNTT Online');
        $mail->addAddress($email, $full_name);

        $mail->isHTML(true);
        $mail->Subject = 'Tài khoản học tập của bạn đã sẵn sàng';
        $mail->Body    = "
        <h2>Xin chào $full_name!</h2>
        <p>Chào mừng bạn đến với nền tảng học CNTT.</p>
        <p>Tài khoản:</p>
        <ul>
            <li>Email: <strong>$email</strong></li>
            <li>Mật khẩu: <strong>$pass</strong> (đổi ngay sau khi đăng nhập)</li>
        </ul>
        <p>Đăng nhập: <a href='" . BASE_URL . "login'>Tại đây</a></p>
        <p>Hỗ trợ: <a href='" . ZALO_LINK . "'>Chat Zalo ngay</a></p>
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Email fail: " . $mail->ErrorInfo);
    }

    return true;
}
