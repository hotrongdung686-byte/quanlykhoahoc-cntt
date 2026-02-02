<?php if (isset($_SESSION['user_id'])): ?>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <?= htmlspecialchars($_SESSION['full_name']) ?>
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= BASE_URL ?>my-courses">Khóa học của tôi</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin">Quản trị</a></li>
            <?php endif; ?>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="<?= BASE_URL ?>logout">Đăng xuất</a></li>
        </ul>
    </li>
<?php else: ?>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>login">Đăng nhập</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>register">Đăng ký</a></li>
<?php endif; ?>