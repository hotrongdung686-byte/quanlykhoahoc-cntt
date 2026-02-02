<?php
class PaymentController extends Controller
{
    public function vnpayReturn()
    {
        $vnp_HashSecret = VNPAY_HASH_SECRET;
        $inputData = $_GET;
        $returnData = [];

        $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHashType']);
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);

        $hashData = "";
        foreach ($inputData as $key => $value) {
            $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
        }
        $hashData = ltrim($hashData, '&');

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

        $order_id = $inputData['vnp_TxnRef'] ?? 0;

        if ($secureHash == $vnp_SecureHash) {
            if ($inputData['vnp_ResponseCode'] == '00') {
                // Thanh toán thành công
                $orderModel = new Order();
                $orderModel->updateStatus($order_id, 'paid', date('Y-m-d H:i:s'));

                // Lấy thông tin order để tạo account nếu cần
                $order = $orderModel->db->prepare("SELECT * FROM orders WHERE id = ?");
                $order->execute([$order_id]);
                $order = $order->fetch();

                $email = $order['guest_email'] ?? '';
                $full_name = $order['guest_name'] ?? '';

                if ($email && !$order['user_id']) {
                    createStudentAccountIfNotExists($email, $full_name);

                    $userModel = new User();
                    $newUser = $userModel->findByEmail($email);
                    $user_id = $newUser ? $newUser['id'] : null;

                    if ($user_id) {
                        $enrollModel = new Enrollment();
                        // Giả sử chỉ 1 khóa trong order (có thể loop nếu nhiều)
                        $itemStmt = $orderModel->db->prepare("SELECT course_id FROM order_items WHERE order_id = ?");
                        $itemStmt->execute([$order_id]);
                        $item = $itemStmt->fetch();
                        if ($item) {
                            $enrollModel->create($user_id, $item['course_id'], $order_id);
                        }
                    }
                }

                $this->redirect('thanks');
            } else {
                echo "Giao dịch thất bại: Mã lỗi " . $inputData['vnp_ResponseCode'];
            }
        } else {
            echo "Chữ ký không hợp lệ";
        }
    }
}
