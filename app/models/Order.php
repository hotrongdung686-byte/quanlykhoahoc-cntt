<?php
class Order
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getPdo();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO orders (user_id, guest_email, guest_name, total_amount, payment_method, payment_status)
            VALUES (:user_id, :guest_email, :guest_name, :total_amount, :payment_method, 'pending')
        ");
        $stmt->execute([
            ':user_id'       => $data['user_id'] ?? null,
            ':guest_email'   => $data['guest_email'] ?? null,
            ':guest_name'    => $data['guest_name'] ?? null,
            ':total_amount'  => $data['total_amount'],
            ':payment_method' => $data['payment_method'] ?? 'cod'  // mặc định cod cho giả lập
        ]);
        return $this->db->lastInsertId();
    }

    public function createItem($order_id, $course_id, $price)
    {
        $stmt = $this->db->prepare("
            INSERT INTO order_items (order_id, course_id, price_at_purchase)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$order_id, $course_id, $price]);
    }

    public function updateStatus($order_id, $status, $paid_at = null)
    {
        $sql = "UPDATE orders SET payment_status = ? ";
        if ($paid_at) $sql .= ", paid_at = ?";
        $sql .= " WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $params = [$status];
        if ($paid_at) $params[] = $paid_at;
        $params[] = $order_id;
        $stmt->execute($params);
    }
}
