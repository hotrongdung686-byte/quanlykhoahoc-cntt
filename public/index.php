<?php
session_start();

// Load config đầu tiên
require_once __DIR__ . '/../app/config/config.php';

// Load core
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Middleware.php';
require_once __DIR__ . '/../app/helpers/functions.php';

// Autoload
spl_autoload_register(function ($class) {
    $dirs = ['controllers', 'models', 'middleware'];
    foreach ($dirs as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";
        if (file_exists($file)) require $file;
    }
});

// Page
$page = $_GET['page'] ?? 'home';
$page = rtrim($page, '/');

// Middleware
$middlewares = [
    'checkout'                  => ['Auth'],
    'checkout/process'          => ['Auth'],
    'my-courses'                => ['Auth'],
    'admin'                     => ['Auth', 'Admin'],
    'admin/dashboard'           => ['Auth', 'Admin'],
    'admin/courses'             => ['Auth', 'Admin'],
    'admin/course/add'          => ['Auth', 'Admin'],
    'admin/course/edit'         => ['Auth', 'Admin'],
];

$chain = $middlewares[$page] ?? [];
$passed = true;

foreach ($chain as $mw) {
    $obj = new $mw();
    if (!$obj->handle()) {
        $passed = false;
        break;
    }
}

if (!$passed) exit;

// Dispatch
switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;
    case 'courses':
        (new CourseController())->index();
        break;
    case (preg_match('#^course/(.+)$#', $page, $matches) ? true : false):
        (new CourseController())->detail($matches[1]);
        break;
    case (preg_match('#^checkout/(\d+)$#', $page, $matches) ? true : false):
        (new CheckoutController())->show((int)$matches[1]);
        break;
    case 'checkout/process':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new CheckoutController())->process();
        } else {
            echo "Phương thức không được phép";
        }
        break;
    case 'thanks':
        (new CheckoutController())->thanks();
        break;
    case 'my-courses':
        (new CourseController())->myCourses();
        break;
    case (preg_match('#^update-progress/(\d+)/(\d+)$#', $page, $matches) ? true : false):
        (new EnrollmentController())->updateProgress((int)$matches[1], (int)$matches[2]);
        break;
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->loginProcess();
        } else {
            (new AuthController())->loginForm();
        }
        break;
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->registerProcess();
        } else {
            (new AuthController())->registerForm();
        }
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'payment/vnpay/return':
        (new PaymentController())->vnpayReturn();
        break;
    case 'admin':
    case 'admin/dashboard':
        (new AdminController())->dashboard();
        break;
    case 'admin/courses':
        (new AdminController())->courses();
        break;
    case 'admin/course/add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->addCourse();
        } else {
            (new AdminController())->addCourseForm();
        }
        break;
    case (preg_match('#^admin/course/edit/(\d+)$#', $page, $matches) ? true : false):
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AdminController())->editCourse((int)$matches[1]);
        } else {
            (new AdminController())->editCourseForm((int)$matches[1]);
        }
        break;
    default:
        http_response_code(404);
        echo "<h1>404 - Không tìm thấy trang</h1>";
}
