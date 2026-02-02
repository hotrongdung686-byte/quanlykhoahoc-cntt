<?php include '../views/layouts/main.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quản lý khóa học</h2>
        <a href="<?= BASE_URL ?>admin/course/add" class="btn btn-success">Thêm khóa học mới</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Giảng viên</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course['id'] ?></td>
                    <td><?= htmlspecialchars($course['title']) ?></td>
                    <td><?= number_format($course['price']) ?> ₫</td>
                    <td><?= htmlspecialchars($course['category_name'] ?? 'Chưa phân loại') ?></td>
                    <td><?= htmlspecialchars($course['instructor_name'] ?? 'N/A') ?></td>
                    <td>
                        <span class="badge bg-<?= $course['is_published'] ? 'success' : 'danger' ?>">
                            <?= $course['is_published'] ? 'Đã xuất bản' : 'Bản nháp' ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>admin/course/edit/<?= $course['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <!-- Thêm nút xóa nếu cần -->
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($courses)): ?>
                <tr>
                    <td colspan="7" class="text-center">Chưa có khóa học nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>