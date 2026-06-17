<?php

class OrderModel
{
    private $conn;
    private $table_name = "orders";

    // Hàm khởi tạo nhận kết nối database từ Controller truyền sang
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // =========================================================================
    // 🛒 PHÂN HỆ KHÁCH HÀNG: ĐẶT HÀNG & LỊCH SỬ MUA SẮM
    // =========================================================================

    /**
     * Khởi tạo đơn hàng mới trong bảng orders
     */
    public function createOrder($userId, $totalAmount, $shippingAddress, $paymentMethod)
    {
        try {
            // Sử dụng trường account_id chuẩn theo ràng buộc khóa ngoại thực tế của Kiệt
            $query = "INSERT INTO " . $this->table_name . " (account_id, total_amount, shipping_address, payment_method, status) 
                      VALUES (:account_id, :total_amount, :shipping_address, :payment_method, 'Pending')";
            
            $stmt = $this->conn->prepare($query);

            $userId = intval($userId);
            $totalAmount = floatval($totalAmount);
            $shippingAddress = htmlspecialchars(strip_tags(trim($shippingAddress)));
            $paymentMethod = htmlspecialchars(strip_tags(trim($paymentMethod)));

            $stmt->bindParam(':account_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':total_amount', $totalAmount);
            $stmt->bindParam(':shipping_address', $shippingAddress);
            $stmt->bindParam(':payment_method', $paymentMethod);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId(); // Trả về ID đơn hàng vừa tạo để nạp chi tiết đơn
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Lưu chi tiết từng sản phẩm trong đơn hàng vào bảng order_details
     */
    public function createOrderDetail($orderId, $productId, $quantity, $price)
    {
        try {
            $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            
            $stmt = $this->conn->prepare($query);

            $orderId = intval($orderId);
            $productId = intval($productId);
            $quantity = intval($quantity);
            $price = floatval($price);

            $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt->bindParam(':price', $price);

            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // =========================================================================
    // 🛡️ PHÂN HỆ ADMIN: TRUY VẤN VÀ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
    // =========================================================================

    /**
     * Admin lấy toàn bộ đơn hàng trong hệ thống (Đồng bộ với hàm index() / adminList() của Controller)
     */
    public function getAllOrders()
    {
        try {
            // Sử dụng trường account_id để liên kết lấy thông tin tài khoản
            $query = "SELECT o.*, a.username, a.fullname, a.email, a.phone 
                      FROM " . $this->table_name . " o 
                      LEFT JOIN accounts a ON o.account_id = a.id 
                      ORDER BY o.id DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Lấy thông tin chung của 1 đơn hàng cụ thể theo ID
     */
    public function getOrderById($id)
    {
        try {
            // Sử dụng trường account_id để liên kết lấy thông tin tài khoản
            $query = "SELECT o.*, a.username, a.fullname, a.email, a.phone 
                      FROM " . $this->table_name . " o 
                      LEFT JOIN accounts a ON o.account_id = a.id 
                      WHERE o.id = :id LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $id = intval($id);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Lấy chi tiết danh sách sản phẩm đã mua của đơn hàng đó
     */
    public function getOrderDetails($orderId)
    {
        try {
            // JOIN với bảng products để bốc ảnh thumbnail và tên sản phẩm lên hóa đơn
            $query = "SELECT od.*, p.name as product_name, p.image 
                      FROM order_details od 
                      LEFT JOIN products p ON od.product_id = p.id 
                      WHERE od.order_id = :order_id";
            
            $stmt = $this->conn->prepare($query);
            $orderId = intval($orderId);
            $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Admin cập nhật trạng thái đơn hàng (Pending, Processing, Completed, Cancelled)
     */
    public function updateOrderStatus($orderId, $status)
    {
        try {
            $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $orderId = intval($orderId);
            $status = htmlspecialchars(strip_tags(trim($status)));

            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            $stmt->bindParam(':id', $orderId, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}