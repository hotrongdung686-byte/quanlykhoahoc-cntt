<?php
class AdminController extends Controller
{
    public function dashboard()
    {
        $courseModel = new Course();
        $totalCourses = $courseModel->countPublished(); // hoặc count tất cả
        $totalUsers   = $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn(); // ví dụ

        $this->view('admin/dashboard', [
            'totalCourses' => $totalCourses,
            'totalUsers'   => $totalUsers
        ]);
    }

    public function courses()
    {
        $courseModel = new Course();
        $courses = $courseModel->getAll(); // thêm method getAll vào Course model nếu cần

        $this->view('admin/courses', ['courses' => $courses]);
    }

    public function addCourseForm()
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $instructorModel = new User();
        $instructors = $instructorModel->getAllInstructors(); // thêm method lấy user role='instructor'

        $this->view('admin/course-add', [
            'categories'   => $categories,
            'instructors'  => $instructors
        ]);
    }

    public function addCourse()
    {
        // Xử lý POST
        $title          = trim($_POST['title'] ?? '');
        $slug           = $this->createSlug($title);
        $description    = $_POST['description'] ?? '';
        $short_desc     = $_POST['short_description'] ?? '';
        $price          = (float)($_POST['price'] ?? 0);
        $discount_price = (float)($_POST['discount_price'] ?? 0);
        $category_id    = (int)($_POST['category_id'] ?? 0);
        $instructor_id  = (int)($_POST['instructor_id'] ?? 0);
        $level          = $_POST['level'] ?? 'beginner';
        $duration       = (int)($_POST['duration_minutes'] ?? 0);
        $trailer_url    = trim($_POST['trailer_url'] ?? '');
        $thumbnail      = ''; // xử lý upload file sau nếu cần

        if (empty($title) || empty($description)) {
            die("Tiêu đề và mô tả không được để trống");
        }

        $courseModel = new Course();
        $stmt = $courseModel->db->prepare("
            INSERT INTO courses (title, slug, description, short_description, price, discount_price, category_id, instructor_id, level, duration_minutes, trailer_url, thumbnail, is_published)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([$title, $slug, $description, $short_desc, $price, $discount_price ?: null, $category_id ?: null, $instructor_id ?: null, $level, $duration, $trailer_url, $thumbnail]);

        $this->redirect('admin/courses');
    }

    public function editCourseForm($id)
    {
        $courseModel = new Course();
        $course = $courseModel->getById($id);

        if (!$course) die("Khóa học không tồn tại");

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('admin/course-edit', [
            'course'     => $course,
            'categories' => $categories
        ]);
    }

    public function editCourse($id)
    {
        // Tương tự addCourse, nhưng UPDATE
        // ... (bạn có thể copy logic từ addCourse và thay bằng UPDATE WHERE id = ?)
        // Ví dụ:
        $title = trim($_POST['title'] ?? '');
        $slug  = $this->createSlug($title);
        // ... lấy các field khác tương tự

        $courseModel = new Course();
        $stmt = $courseModel->db->prepare("
            UPDATE courses SET title = ?, slug = ?, description = ?, price = ?, ... WHERE id = ?
        ");
        // execute với params

        $this->redirect('admin/courses');
    }

    private function createSlug($string)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        return $slug;
    }
}
