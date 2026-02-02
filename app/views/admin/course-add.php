<?php include '../views/layouts/main.php'; ?>

<div class="container py-5">
    <h2>Thêm khóa học mới</h2>
    <form action="<?= BASE_URL ?>admin/course/add" method="POST" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Tiêu đề khóa học *</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả ngắn</label>
            <textarea name="short_description" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả chi tiết *</label>
            <textarea name="description" class="form-control" rows="6" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Giá gốc (₫)</label>
                <input type="number" name="price" class="form-control" min="0" step="1000">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Giá giảm (₫)</label>
                <input type="number" name="discount_price" class="form-control" min="0" step="1000">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="category_id" class="form-select">
                <option value="">Chọn danh mục</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <!-- Thêm field trailer_url, level, duration_minutes, instructor_id tương tự -->
        <button type="submit" class="btn btn-primary btn-lg">Thêm khóa học</button>
    </form>
</div>