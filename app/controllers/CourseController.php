<?php
class CourseController extends Controller
{
    public function index()
    {
        $courseModel = new Course();
        $categoryModel = new Category();  // mình sẽ tạo model này ngay dưới

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        $category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

        $courses = $courseModel->getAllPublished($perPage, $offset, $category_id);
        $total = $courseModel->countPublished($category_id);
        $totalPages = ceil($total / $perPage);

        $categories = $categoryModel->getAll();

        $this->view('courses', [
            'courses'      => $courses,
            'categories'   => $categories,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'currentCategory' => $category_id
        ]);
    }
    public function detail($slug)
    {
        $courseModel = new Course();
        $course = $courseModel->getBySlug($slug);

        if (!$course) {
            http_response_code(404);
            echo "<h1>Khóa học không tồn tại hoặc chưa được xuất bản</h1>";
            exit;
        }

        $lessons = $courseModel->getLessons($course['id']);

        // Kiểm tra user đã mua khóa chưa → lấy enrollment
        $enroll = null;
        if (isset($_SESSION['user_id'])) {
            $enrollModel = new Enrollment();
            $enroll = $enrollModel->getByUserAndCourse($_SESSION['user_id'], $course['id']);
        }

        $this->view('course-detail', [
            'course'  => $course,
            'lessons' => $lessons
        ]);
    }
    public function myCourses()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login?redirect=my-courses');
        }

        $user_id = $_SESSION['user_id'];

        $enrollModel = new Enrollment();
        $enrollments = $enrollModel->getByUser($user_id); // thêm method này dưới

        $this->view('my-courses', [
            'enrollments' => $enrollments
        ]);
    }
}
