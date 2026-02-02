<?php include 'layouts/main.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- Thông tin khóa học -->
        <div class="col-lg-8">
            <h1 class="fw-bold mb-3"><?= htmlspecialchars($course['title']) ?></h1>
            <p class="text-muted mb-4">
                <span class="me-3"><i class="bi bi-person"></i> Giảng viên: <?= htmlspecialchars($course['instructor_name']) ?></span>
                <span class="me-3"><i class="bi bi-tag"></i> <?= htmlspecialchars($course['category_name']) ?></span>
                <span><i class="bi bi-clock"></i> <?= $course['duration_minutes'] ?> phút</span>
            </p>

            <!-- Trailer hoặc video đầu tiên -->
            <?php if ($course['trailer_url']): ?>
                <div class="ratio ratio-16x9 mb-4">
                    <iframe src="<?= htmlspecialchars($course['trailer_url']) ?>" allowfullscreen></iframe>
                </div>
            <?php endif; ?>

            <h4 class="mt-5">Mô tả khóa học</h4>
            <div class="mb-5"><?= nl2br(htmlspecialchars($course['description'])) ?></div>

            <!-- Danh sách bài học -->
            <h4 class="mt-5">Nội dung khóa học</h4>
            <div class="accordion" id="lessonsAccordion">
                <?php foreach ($lessons as $index => $lesson): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#lesson<?= $lesson['id'] ?>"
                                onclick="location.href='<?= BASE_URL ?>update-progress/<?= $enroll['id'] ?? '0' ?>/<?= $lesson['id'] ?>'">
                                <?= $lesson['order_number'] ?>. <?= htmlspecialchars($lesson['title']) ?>
                                <span class="badge bg-secondary ms-2"><?= $lesson['duration_minutes'] ?> phút</span>
                                <?php if ($lesson['is_free']): ?>
                                    <span class="badge bg-success ms-2">Miễn phí</span>
                                <?php endif; ?>
                            </button>
                        </h2>
                        <div id="lesson<?= $lesson['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>">
                            <div class="accordion-body">
                                <?php if ($lesson['video_url']): ?>
                                    <div class="ratio ratio-16x9 mb-3">
                                        <iframe src="<?= htmlspecialchars($lesson['video_url']) ?>" allowfullscreen></iframe>
                                    </div>
                                <?php endif; ?>
                                <p><?= nl2br(htmlspecialchars($lesson['content'] ?: 'Chưa có mô tả chi tiết.')) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-5">
                <a href="<?= BASE_URL ?>checkout/<?= $course['id'] ?>" class="btn btn-primary btn-lg w-100">
                    Đăng ký học ngay - <?= $course['discount_price'] ? number_format($course['discount_price']) : number_format($course['price']) ?> ₫
                </a>
            </div>
        </div>

        <!-- Sidebar (thông tin giá, instructor, v.v.) -->
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 80px;">
                <img src="<?= htmlspecialchars($course['thumbnail']) ?>" class="card-img-top" alt="Thumbnail">
                <div class="card-body">
                    <h4 class="card-title text-primary fw-bold">
                        <?= $course['discount_price'] ? number_format($course['discount_price']) : number_format($course['price']) ?> ₫
                    </h4>
                    <?php if ($course['discount_price']): ?>
                        <p class="text-muted text-decoration-line-through"><?= number_format($course['price']) ?> ₫</p>
                    <?php endif; ?>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="bi bi-book"></i> <?= count($lessons) ?> bài học</li>
                        <li class="list-group-item"><i class="bi bi-clock"></i> <?= $course['duration_minutes'] ?> phút</li>
                        <li class="list-group-item"><i class="bi bi-bar-chart"></i> <?= ucfirst($course['level']) ?></li>
                    </ul>
                    <a href="<?= BASE_URL ?>checkout/<?= $course['id'] ?>" class="btn btn-success w-100 mt-3">Mua ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layouts/main.php'; ?>