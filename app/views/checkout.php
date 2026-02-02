<?php include 'layouts/main.php'; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Thanh toán khóa học: <?= htmlspecialchars($course['title']) ?></h2>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tổng tiền:
                        <span class="text-primary fw-bold">
                            <?= number_format($course['discount_price'] ?: $course['price']) ?> ₫
                        </span>
                    </h5>

                    <form action="<?= BASE_URL ?>checkout/process" method="POST">
                        <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

                        <?php if ($user): ?>
                            <p class="text-muted">Bạn đang đăng nhập với: <strong><?= htmlspecialchars($user['email']) ?></strong></p>
                        <?php else: ?>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Phương thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="vnpay">VNPay</option>
                                <option value="momo">MoMo</option>
                                <option value="zalopay">ZaloPay</option>
                                <option value="cod" selected>Thanh toán khi nhận (giả lập)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 mt-3">
                            Thanh toán ngay
                        </button>
                    </form>

                    <p class="text-center mt-4 text-muted small">
                        Bằng cách thanh toán, bạn đồng ý với <a href="#">Điều khoản dịch vụ</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>