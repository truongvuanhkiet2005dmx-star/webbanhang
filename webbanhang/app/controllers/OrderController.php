<?php
class OrderController {
    private $orderModel;
    private $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Nhúng Database và Model đúng chuẩn cấu trúc dự án
        require_once 'app/config/database.php';
        require_once 'app/models/OrderModel.php';
        
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    // =========================================================================
    // 🛒 PHÂN HỆ CLIENT: ĐẶT HÀNG & THANH TOÁN (CÔNG KHAI)
    // =========================================================================

    public function checkout() {
        // Kiểm tra đăng nhập 
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        // Kiểm tra giỏ hàng 
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header('Location: /webbanhang/index.php?url=product');
            exit();
        }

        // Nếu người dùng bấm nút "XÁC NHẬN ĐẶT HÀNG" (gửi POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $paymentMethod = $_POST['payment_method'] ?? 'COD'; 
            $shippingAddress = $_POST['address'] ?? ''; // Bổ sung lấy địa chỉ giao hàng
            
            $totalAmount = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            // Lưu đơn hàng (Đồng bộ thứ tự truyền tham số vào hàm createOrder của Model bạn)
            $orderId = $this->orderModel->createOrder($userId, $totalAmount, $shippingAddress, $paymentMethod);

            if ($orderId) {
                foreach ($_SESSION['cart'] as $productId => $item) {
                    $this->orderModel->createOrderDetail($orderId, $productId, $item['quantity'], $item['price']);
                }

                // Xóa giỏ hàng sau khi đặt xong
                unset($_SESSION['cart']);

                // Chuyển hướng sang action success theo chuẩn route index.php
                header('Location: /webbanhang/index.php?url=order/success');
                exit();
            }
        }

        // Tối ưu hóa đường dẫn tuyệt đối an toàn chống vỡ trang trên XAMPP
        $viewPath = dirname(__DIR__, 2) . '/app/views/product/checkout.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            $fallbackPath = dirname(__DIR__, 2) . '/app/views/order/checkout.php';
            if (file_exists($fallbackPath)) {
                include $fallbackPath;
            } else {
                die("Lỗi hệ thống: Không tìm thấy file giao diện thanh toán tại: views/product/checkout.php");
            }
        }
    }

    public function success() {
        // Hiển thị giao diện thông báo đặt hàng thành công của khách
        $viewPath = dirname(__DIR__, 2) . '/app/views/product/orderConfirmation.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            $fallbackPath = dirname(__DIR__, 2) . '/app/views/order/success.php';
            if (file_exists($fallbackPath)) {
                include $fallbackPath;
            } else {
                die("Lỗi hệ thống: Không tìm thấy file giao diện xác nhận đơn hàng.");
            }
        }
    }


    // =========================================================================
    // 🛡️ PHÂN HỆ ADMIN: QUẢN LÝ ĐƠN HÀNG TOÀN HỆ THỐNG (CÓ CHẶN QUYỀN)
    // =========================================================================

    /**
     * Hàm nội bộ dùng để tự động chặn các tài khoản không phải Admin
     */
    private function checkAdminAccess() {
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }
    }

    /**
     * Hàm index() mặc định được gọi từ menu "Quản lý Hóa đơn" trên Canvas
     * Điều phối trực tiếp đến danh sách quản lý đơn hàng của Admin
     */
    public function index() {
        $this->adminList();
    }

    /**
     * Admin xem danh sách toàn bộ đơn hàng (Action: adminList)
     * URL: index.php?url=order/adminList
     */
    public function adminList() {
        $this->checkAdminAccess(); // Chốt chặn bảo mật
        
        $orders = $this->orderModel->getAllOrders(); 
        
        // Tối ưu đường dẫn tuyệt đối an toàn cho trang danh sách đơn hàng
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/order/index.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi hệ thống: Không tìm thấy file views/admin/order/index.php. Hãy chắc chắn bạn đã tạo file này!");
        }
    }

    /**
     * Admin xem chi tiết 1 đơn hàng cụ thể (Action: adminShow)
     * URL: index.php?url=order/adminShow&id=...
     */
    public function adminShow($id) {
        $this->checkAdminAccess(); // Chốt chặn bảo mật
        $id = intval($id);
        
        $order = $this->orderModel->getOrderById($id);
        $orderDetails = $this->orderModel->getOrderDetails($id);
        
        if ($order) {
            // Tối ưu đường dẫn tuyệt đối cho trang chi tiết đơn hàng
            $viewPath = dirname(__DIR__, 2) . '/app/views/admin/order/show.php';
            if (file_exists($viewPath)) {
                include $viewPath;
            } else {
                die("Lỗi hệ thống: Không tìm thấy file views/admin/order/show.php. Hãy chắc chắn bạn đã tạo file này!");
            }
        } else {
            echo "Không tìm thấy đơn hàng này trên hệ thống.";
        }
    }

    /**
     * Admin cập nhật trạng thái đơn hàng: Đang xử lý -> Đã giao / Hủy đơn (Action: updateStatus)
     * URL xử lý POST form
     */
    public function updateStatus() {
        $this->checkAdminAccess(); // Chốt chặn bảo mật
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = intval($_POST['order_id'] ?? 0);
            $status = $_POST['status'] ?? 'Pending';
            
            $result = $this->orderModel->updateOrderStatus($orderId, $status);
            
            if ($result) {
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Cập nhật trạng thái đơn hàng thành công!');
                }
                header('Location: /webbanhang/index.php?url=order/adminShow/' . $orderId);
                exit();
            } else {
                echo "Có lỗi xảy ra khi cập nhật trạng thái đơn hàng.";
            }
        }
    }
}
?>