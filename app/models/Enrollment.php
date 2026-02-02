<?php

class Enrollment
{
    public $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getPdo();
    }

    public function create($user_id, $course_id, $order_id = null)
    {
        $stmt = $this->pdo->prepare("
            INSERT IGNORE INTO enrollments (user_id, course_id, order_id, progress) 
            VALUES (?, ?, ?, 0.00)
        ");
        $stmt->execute([$user_id, $course_id, $order_id]);
    }

    public function getByUser($user_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.title, c.slug, c.thumbnail, c.price, c.discount_price, e.progress
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.user_id = ?
            ORDER BY e.enrolled_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getByUserAndCourse($user_id, $course_id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$user_id, $course_id]);
        return $stmt->fetch();
    }
}
