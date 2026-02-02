<?php

class Course
{
    public $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getPdo();
    }

    public function getAllPublished($limit = 12, $offset = 0, $category_id = null)
    {
        $sql = "SELECT c.*, cat.name as category_name, u.full_name as instructor_name 
                FROM courses c 
                LEFT JOIN categories cat ON c.category_id = cat.id 
                LEFT JOIN users u ON c.instructor_id = u.id 
                WHERE c.is_published = 1";
        if ($category_id) $sql .= " AND c.category_id = ?";
        $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";

        $stmt = $this->pdo->prepare($sql);
        $params = $category_id ? [$category_id, $limit, $offset] : [$limit, $offset];
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countPublished($category_id = null)
    {
        $sql = "SELECT COUNT(*) FROM courses WHERE is_published = 1";
        if ($category_id) $sql .= " AND category_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($category_id ? [$category_id] : []);
        return $stmt->fetchColumn();
    }

    public function getBySlug($slug)
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, cat.name as category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            LEFT JOIN users u ON c.instructor_id = u.id 
            WHERE c.slug = ? AND c.is_published = 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, cat.name as category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            LEFT JOIN users u ON c.instructor_id = u.id 
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getLessons($course_id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_number ASC");
        $stmt->execute([$course_id]);
        return $stmt->fetchAll();
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT c.*, cat.name as category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            LEFT JOIN users u ON c.instructor_id = u.id 
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }
}
