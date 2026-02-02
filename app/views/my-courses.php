<?php include 'layouts/main.php'; ?>

<div class="container py-5">
    <h1 class="mb-4 fw-bold">Khóa học của tôi</h1>

    <?php if (empty($enrollments)): ?>
        <div class="alert alert-info text-center">
            Bạn chưa có khóa học nào. <a href="<?= BASE_URL ?>courses">Khám phá ngay</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($enrollments as $enroll): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($enroll['thumbnail'] ?: 'https://via.placeholder.com/400x225?text=Course') ?>"
                            class="card-img-top" alt="<?= htmlspecialchars($enroll['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($enroll['title']) ?></h5>

                            <!-- Tiến độ học -->
                            <div class="progress mb-3" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: <?= $enroll['progress'] ?>%;" aria-valuenow="<?= $enroll['progress'] ?>"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <?= $enroll['progress'] ?>%
                                </div>
                            </div>

                            <div class="mt-auto">
                                <a href="<?= BASE_URL ?>course/<?= htmlspecialchars($enroll['slug']) ?>"
                                    class="btn btn-primary w-100">
                                    Tiếp tục học
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>