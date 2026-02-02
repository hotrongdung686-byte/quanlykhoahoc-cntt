<?php

define('BASE_URL', 'http://localhost/quanlykhoahoc_cntt/public/');
define('DB_HOST', 'localhost');
define('DB_NAME', 'ql_khoahoc');
define('DB_USER', 'root');
define('DB_PASS', '');

define('ZALO_LINK', 'https://zalo.me/090xxxxxxxx'); // số Zalo hỗ trợ của bạn
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your@gmail.com');
define('SMTP_PASS', 'app-password-16-ky-tu');
define('VNPAY_TMN_CODE', 'YOUR_TMN_CODE_SANDBOX');          // thay bằng mã thật từ sandbox.vnpayment.vn
define('VNPAY_HASH_SECRET', 'YOUR_SECRET_KEY_SANDBOX');     // thay bằng secret thật
define('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
define('VNPAY_RETURN_URL', BASE_URL . 'payment/vnpay/return');
define('BASE_PATH', realpath(__DIR__ . '/../../'));
