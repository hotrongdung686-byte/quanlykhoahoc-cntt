<?php include 'layouts/main.php'; ?>

<div class="container py-5">
    <h1 class="mb-4 fw-bold text-center">Tất cả khóa học</h1>

    <!-- Bộ lọc category -->
    <div class="mb-5">
        <form method="GET" class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?= BASE_URL ?>courses" class="btn <?= !$currentCategory ? 'btn-primary' : 'btn-outline-primary' ?>">Tất cả</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>courses?category=<?= $cat['id'] ?>"
                    class="btn <?= $currentCategory == $cat['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </form>
    </div>

    <!-- Danh sách khóa học -->
    <?php if (empty($courses)): ?>
        <p class="text-center text-muted">Chưa có khóa học nào trong danh mục này.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= htmlspecialchars($course['thumbnail'] ?: 'https://via.placeholder.com/400x225?text=Course') ?>"
                            class="card-img-top" alt="<?= htmlspecialchars($course['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($course['title']) ?></h5>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(substr($course['short_description'] ?: $course['description'], 0, 100)) ?>...
                            </p>
                            <div class="mt-auto">
                                <p class="fw-bold text-primary mb-2">
                                    <?= $course['discount_price'] ? number_format($course['discount_price']) : number_format($course['price']) ?> ₫
                                    <?php if ($course['discount_price']): ?>
                                        <small class="text-muted text-decoration-line-through"><?= number_format($course['price']) ?> ₫</small>
                                    <?php endif; ?>
                                </p>
                                <a href="<?= BASE_URL ?>course/<?= htmlspecialchars($course['slug']) ?>"
                                    class="btn btn-outline-primary w-100">Chi tiết khóa học</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_URL ?>courses?page=<?= $i ?><?= $currentCategory ? '&category=' . $currentCategory : '' ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'layouts/main.php'; ?> <!-- nếu chưa include footer -->