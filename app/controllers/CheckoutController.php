<?php
class CheckoutController extends Controller
{
    public function show($course_id)
    {
        $courseModel = new Course();
        $course = $courseModel->getById($course_id);

        if (!$course) {
            die("Khóa học không tồn tại hoặc chưa được xuất bản.");
        }

        $user = null;
        if (isset($_SESSION['user_id'])) {
            $userModel = new User();
            $user = $userModel->find($_SESSION['user_id']);
        }

        $this->view('checkout', [
            'course' => $course,
            'user'   => $user
        ]);
    }

    public function process()
    {
        $course_id       = (int)($_POST['course_id'] ?? 0);
        $email           = trim($_POST['email'] ?? '');
        $full_name       = trim($_POST['full_name'] ?? '');
        $payment_method  = $_POST['payment_method'] ?? 'cod';

        if ($course_id <= 0 || empty($email) || empty($full_name)) {
            die("Thông tin không hợp lệ. Vui lòng quay lại và điền đầy đủ.");
        }

        // Kiểm tra khóa học tồn tại
        $courseModel = new Course();
        $course = $courseModel->getById($course_id);
        if (!$course) die("Khóa học không tồn tại.");

        $price = $course['discount_price'] > 0 ? $course['discount_price'] : $course['price'];

        // Tạo order
        $orderModel = new Order();
        $orderData = [
            'total_amount'   => $price,
            'payment_method' => $payment_method,
        ];

        $user_id = null;
        if (isset($_SESSION['user_id'])) {
            $orderData['user_id'] = $_SESSION['user_id'];
            $user_id = $_SESSION['user_id'];
        } else {
            $orderData['guest_email'] = $email;
            $orderData['guest_name']  = $full_name;
        }

        $order_id = $orderModel->create($orderData);
        $orderModel->createItem($order_id, $course_id, $price);

        // Giả lập thanh toán thành công ngay (cho test)
        // $orderModel->updateStatus($order_id, 'paid', date('Y-m-d H:i:s'));

        // ... bằng code redirect VNPay dưới đây

        $vnp_TxnRef = $order_id;
        $vnp_OrderInfo = "Thanh toan khoa hoc #" . $course_id;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $price * 100; // VNPay nhân 100
        $vnp_Locale = 'vn';
        // $vnp_BankCode = 'NCB'; // nếu muốn chỉ định ngân hàng, để trống để hiển thị tất cả

        $inputData = [
            "vnp_Version"    => "2.1.0",
            "vnp_TmnCode"    => VNPAY_TMN_CODE,
            "vnp_Amount"     => $vnp_Amount,
            "vnp_Command"    => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode"   => "VND",
            "vnp_IpAddr"     => $_SERVER['REMOTE_ADDR'],
            "vnp_Locale"     => $vnp_Locale,
            "vnp_OrderInfo"  => $vnp_OrderInfo,
            "vnp_OrderType"  => $vnp_OrderType,
            "vnp_ReturnUrl"  => VNPAY_RETURN_URL,
            "vnp_TxnRef"     => $vnp_TxnRef,
        ];

        // if (!empty($vnp_BankCode)) $inputData['vnp_BankCode'] = $vnp_BankCode;

        ksort($inputData);
        $query = http_build_query($inputData);
        $hashdata = urldecode($query);

        $vnpSecureHash = hash_hmac('sha512', $hashdata, VNPAY_HASH_SECRET);
        $vnp_Url = VNPAY_URL . "?" . $query . "&vnp_SecureHash=" . $vnpSecureHash;

        header('Location: ' . $vnp_Url);
        exit;

        // Tạo tài khoản nếu là guest
        if (!isset($_SESSION['user_id'])) {
            createStudentAccountIfNotExists($email, $full_name);

            // Lấy user_id mới tạo
            $userModel = new User();
            $newUser = $userModel->findByEmail($email);
            if ($newUser) {
                $user_id = $newUser['id'];
            }
        }

        // Ghi enrollment
        if ($user_id) {
            $enrollModel = new Enrollment();
            $enrollModel->create($user_id, $course_id, $order_id);
        }

        // Chuyển hướng trang cảm ơn
        $this->redirect('thanks');
    }

    public function thanks()
    {
        $this->view('thanks', []);
    }
}
