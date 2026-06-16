<?php
class OrderController {
    private $orderModel;

    public function __construct() {
        // Sử dụng ROOT_PATH để nhúng Model cho chuẩn xác
        require_once ROOT_PATH . 'app/models/OrderModel.php';
        $this->orderModel = new OrderModel();
    }

    public function checkout() {
        // Kiểm tra đăng nhập (mục 2.4) 
        if (!isset($_SESSION['user'])) {
            header('Location: /account/login');
            exit();
        }

        // Kiểm tra giỏ hàng (mục 2.4) 
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header('Location: /product');
            exit();
        }

        // Nếu người dùng bấm nút "XÁC NHẬN ĐẶT HÀNG" (gửi POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $paymentMethod = $_POST['payment_method']; // COD hoặc Thẻ tín dụng [cite: 19]
            
            $totalAmount = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            // Lưu đơn hàng
            $orderId = $this->orderModel->createOrder($userId, $totalAmount, $paymentMethod);

            if ($orderId) {
                foreach ($_SESSION['cart'] as $productId => $item) {
                    $this->orderModel->createOrderDetail($orderId, $productId, $item['quantity'], $item['price']);
                }

                // Xóa giỏ hàng sau khi đặt xong
                unset($_SESSION['cart']);

                // Chuyển hướng sang action success bằng cách gõ URL tự động
                header('Location: /order/success');
                exit();
            }
        }

        // Nếu chỉ truy cập vào xem trang thanh toán (GET), hiển thị giao diện checkout
        require_once ROOT_PATH . 'app/views/order/checkout.php';
    }

    public function success() {
        // Hiển thị giao diện thông báo đặt hàng thành công
        require_once ROOT_PATH . 'app/views/order/success.php';
    }
}