<?php
class EnrollmentController extends Controller
{
    public function updateProgress($enrollment_id, $lesson_id)
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo "Vui lòng đăng nhập";
            exit;
        }

        $enrollModel = new Enrollment();
        $enroll = $enrollModel->db->prepare("SELECT * FROM enrollments WHERE id = ? AND user_id = ?");
        $enroll->execute([$enrollment_id, $_SESSION['user_id']]);
        $enroll = $enroll->fetch();

        if (!$enroll) {
            http_response_code(403);
            echo "Không có quyền";
            exit;
        }

        // Giả lập: tăng progress 10% mỗi lần click lesson (thực tế bạn có thể tính dựa trên thời gian xem video)
        $newProgress = min(100, $enroll['progress'] + 10);

        $stmt = $enrollModel->db->prepare("UPDATE enrollments SET progress = ?, last_accessed_at = NOW() WHERE id = ?");
        $stmt->execute([$newProgress, $enrollment_id]);

        // Redirect về trang chi tiết khóa học
        $courseModel = new Course();
        $course = $courseModel->getById($enroll['course_id']);
        $this->redirect('course/' . $course['slug']);
    }
}
