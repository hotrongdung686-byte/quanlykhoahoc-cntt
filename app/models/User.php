<?php

class User
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getPdo();
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllInstructors()
    {
        $stmt = $this->pdo->prepare("SELECT id, full_name FROM users WHERE role = 'instructor'");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
