<?php include 'layouts/main.php'; ?>

<!-- Hero -->
<section class="bg-dark text-white py-5 text-center" style="background: linear-gradient(to right, #0f2027, #203a43, #2c5364);">
    <div class="container">
        <h1 class="display-4 fw-bold">Học CNTT cùng Web<br>bán khóa học</h1>
        <p class="lead my-4">Quản lý khóa học dễ dàng, thanh toán nhanh chóng, trải nghiệm như Udemy</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?= BASE_URL ?>register" class="btn btn-light btn-lg px-5">Đăng ký ngay</a>
            <a href="<?= BASE_URL ?>courses" class="btn btn-outline-light btn-lg px-5">Tìm hiểu thêm</a>
        </div>
    </div>
</section>

<!-- Về chúng tôi -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-4">Về trung tâm của chúng tôi</h2>
                <p>Chúng tôi cung cấp khóa học CNTT chất lượng cao, dễ tiếp cận, quản lý thanh toán tiện lợi và hỗ trợ tận tình.</p>
                <blockquote class="blockquote">
                    <p class="mb-0">"Khóa học rất thực tế và dễ hiểu."</p>
                    <footer class="blockquote-footer">Minh Anh</footer>
                </blockquote>
                <a href="<?= BASE_URL ?>register" class="btn btn-primary mt-3">Đăng ký ngay</a>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1516321310764-9f3c9619d7d7?w=800" alt="Code" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Dịch vụ -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Dịch vụ</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-body text-center">
                        <h3>Đăng ký nhanh</h3>
                        <p>Tiết kiệm thời gian, đăng ký chỉ trong vài giây.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-body text-center">
                        <h3>Thanh toán an toàn</h3>
                        <p>Hỗ trợ VNPay, MoMo, ZaloPay, PayPal, Stripe...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-body text-center">
                        <h3>Hỗ trợ tận tâm</h3>
                        <p>Giảng viên chuyên nghiệp, hỗ trợ 24/7 qua Zalo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Đánh giá (testimonials) -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Học viên nói gì</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <p class="fst-italic">"Khóa học rất chi tiết, giúp tôi nâng cao kỹ năng CNTT nhanh chóng."</p>
                        <p class="fw-bold">Lan</p>
                        <div class="text-warning">★★★★★</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Khóa học nổi bật -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Khóa học nổi bật</h2>
        <div class="row g-4">
            <?php foreach ($featuredCourses as $course): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($course['thumbnail'] ?: 'https://via.placeholder.com/400x225?text=Course') ?>" class="card-img-top" alt="<?= htmlspecialchars($course['title']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($course['title']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars($course['short_description'] ?: substr($course['description'], 0, 120) . '...') ?></p>
                            <p class="fw-bold text-primary">
                                <?= $course['discount_price'] ? number_format($course['discount_price']) : number_format($course['price']) ?> VNĐ
                                <?php if ($course['discount_price']): ?>
                                    <small class="text-decoration-line-through text-muted"><?= number_format($course['price']) ?> VNĐ</small>
                                <?php endif; ?>
                            </p>
                            <a href="<?= BASE_URL ?>course/<?= htmlspecialchars($course['slug']) ?>" class="btn btn-outline-primary">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>courses" class="btn btn-primary btn-lg">Xem tất cả khóa học</a>
        </div>
    </div>
</section>

<!-- Liên hệ -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Liên hệ với chúng tôi</h2>
        <div class="row">
            <div class="col-md-6">
                <form action="<?= BASE_URL ?>contact" method="post">
                    <div class="mb-3">
                        <label class="form-label">Tên bạn</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Khóa học quan tâm</label>
                        <select class="form-select">
                            <option>Chọn khóa học</option>
                            <!-- load động từ DB categories hoặc courses -->
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Đăng ký ngay</button>
                </form>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800" alt="Support" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<?php include 'layouts/main.php'; ?> <!-- footer ở đây -->