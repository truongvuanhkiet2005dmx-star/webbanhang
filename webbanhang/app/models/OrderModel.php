<?php
class OrderModel {
    private $db;

    public function __construct() {
        // SỬA TẠI ĐÂY: Dùng ROOT_PATH để đảm bảo an toàn tuyệt đối cho đường dẫn hệ thống
        require_once ROOT_PATH . 'app/config/database.php'; 
        
        // Khởi tạo đối tượng Database từ file của bạn
        $database = new Database();
        
        // Gọi hàm getConnection() để lấy chuỗi kết nối PDO gán vào thuộc tính $db
        $this->db = $database->getConnection(); 
    }

    // Lưu thông tin đơn hàng chung vào bảng 'orders'
    public function createOrder($userId, $totalAmount, $paymentMethod) {
        try {
            $sql = "INSERT INTO orders (user_id, total_amount, payment_method, status) 
                    VALUES (:user_id, :total_amount, :payment_method, 'Chờ xử lý')";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':total_amount' => $totalAmount,
                ':payment_method' => $paymentMethod
            ]);

            // Trả về ID của đơn hàng vừa tạo để dùng cho bảng chi tiết
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Lưu từng món hàng vào bảng 'order_details'
    public function createOrderDetail($orderId, $productId, $quantity, $price) {
        try {
            $sql = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                    VALUES (:order_id, :product_id, :quantity, :price)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $productId,
                ':quantity' => $quantity,
                ':price' => $price
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
}