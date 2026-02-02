<?php
// Đảm bảo BASE_PATH đã được định nghĩa trong config.php
include BASE_PATH . '/app/views/layouts/main.php';
?>
<div class="container-fluid d-flex justify-content-center align-items-center min-vh-100 py-4 py-md-5 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden w-100" style="max-width: 450px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-5">
                <h3 class="fw-bold text-primary mb-2">Đăng ký tài khoản</h3>
                <p class="text-muted">Tham gia ngay để khám phá khoá học CNTT chất lượng</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>register" id="registerForm">
                <div class="form-floating mb-4">
                    <input type="text" name="full_name" class="form-control rounded-3" id="regFullName" placeholder="Họ và tên" required>
                    <label for="regFullName">Họ và tên</label>
                </div>

                <div class="form-floating mb-4">
                    <input type="email" name="email" class="form-control rounded-3" id="regEmail" placeholder="name@example.com" required>
                    <label for="regEmail">Email</label>
                </div>

                <div class="form-floating mb-4 position-relative">
                    <input type="password" name="password" class="form-control rounded-3 pe-5" id="regPassword" placeholder="Mật khẩu" required minlength="6">
                    <label for="regPassword">Mật khẩu</label>
                    <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y pe-3 border-0 bg-transparent" onclick="togglePassword('regPassword', this)">
                        <i class="bi bi-eye-slash fs-5 text-muted"></i>
                    </button>
                </div>

                <div class="form-floating mb-5 position-relative">
                    <input type="password" name="password_confirm" class="form-control rounded-3 pe-5" id="regConfirm" placeholder="Xác nhận mật khẩu" required minlength="6">
                    <label for="regConfirm">Xác nhận mật khẩu</label>
                    <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y pe-3 border-0 bg-transparent" onclick="togglePassword('regConfirm', this)">
                        <i class="bi bi-eye-slash fs-5 text-muted"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold shadow-lg" id="registerSubmit">
                    <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                    Tạo tài khoản
                </button>
            </form>

            <p class="text-center mt-4 text-muted">
                Đã có tài khoản?
                <a href="<?= BASE_URL ?>login" class="text-primary fw-bold text-decoration-none">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
</div>

<script>
    // Toggle password
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        }
    }

    // Loading submit
    document.getElementById('registerForm').addEventListener('submit', function() {
        const btn = document.getElementById('registerSubmit');
        btn.disabled = true;
        btn.querySelector('.spinner-border').classList.remove('d-none');
        btn.innerHTML = btn.innerHTML.replace('Tạo tài khoản', 'Đang xử lý...');
    });
</script>

<style>
    /* Giữ nguyên style từ login.php hoặc copy sang file CSS riêng nếu muốn */
    .bg-gradient {
        background-size: cover;
        background-position: center;
    }

    .card {
        transition: all 0.4s ease;
    }

    .card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25) !important;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.35rem rgba(13, 110, 253, 0.25);
        transform: scale(1.03);
    }

    .btn-primary {
        background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
        border: none;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(13, 110, 253, 0.35);
    }

    @media (max-width: 576px) {
        .card-body {
            padding: 2rem 1.25rem !important;
        }

        h3 {
            font-size: 1.6rem !important;
        }

        .btn-lg {
            padding: 0.75rem 1rem !important;
            font-size: 1.05rem !important;
        }
    }
</style>