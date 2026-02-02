<?php include '../views/layouts/main.php'; ?> <!-- hoặc layout admin riêng nếu muốn -->

<div class="container py-5">
    <h1>Admin Dashboard</h1>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng khóa học</h5>
                    <p class="card-text display-4"><?= $totalCourses ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng người dùng</h5>
                    <p class="card-text display-4"><?= $totalUsers ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="<?= BASE_URL ?>admin/courses" class="btn btn-lg btn-primary">Quản lý khóa học</a>
        <!-- Thêm nút quản lý người dùng, đơn hàng sau -->
    </div>
</div>