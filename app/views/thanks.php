<?php include 'layouts/main.php'; ?>

<div class="container text-center py-5">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
    <h2 class="mt-4 text-success">Thanh toán thành công!</h2>
    <p class="lead">Cảm ơn bạn đã mua khóa học. Tài khoản học tập (nếu là lần đầu) đã được gửi về email bạn cung cấp.</p>
    <p>Bạn có thể đăng nhập ngay để bắt đầu học.</p>

    <div class="mt-5">
        <h5>Cần hỗ trợ thêm?</h5>
        <a href="<?= ZALO_LINK ?>" target="_blank" class="btn btn-success btn-lg px-5">
            <i class="bi bi-chat-dots-fill"></i> Chat hỗ trợ qua Zalo ngay
        </a>
    </div>

    <a href="<?= BASE_URL ?>my-courses" class="btn btn-primary mt-4">Vào khu vực học tập</a>
</div>