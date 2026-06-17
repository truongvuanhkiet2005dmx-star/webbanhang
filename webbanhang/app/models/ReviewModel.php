<?php

class ReviewModel
{
    private $conn;
    private $table_name = "reviews"; // Tên bảng lưu đánh giá trong Database

    // Hàm khởi tạo nhận kết nối từ Database chuyển vào
    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Gửi đánh giá mới cho sản phẩm (Mục 2.5)
     */
    public function addReview($order_id, $product_id, $user_id, $rating, $comment)
    {
        $errors = [];

        // Ràng buộc số sao từ 1 đến 5
        $rating = intval($rating);
        if ($rating < 1 || $rating > 5) {
            $errors[] = "Số sao đánh giá phải từ 1 đến 5 sao!";
        }

        // Ràng buộc nội dung nhận xét không quá dài hoặc trống
        if (empty(trim($comment))) {
            $errors[] = "Nội dung nhận xét đánh giá không được để trống!";
        }

        // Kiểm tra xem đơn hàng này, sản phẩm này khách đã đánh giá chưa để tránh spam
        if ($this->hasUserReviewedProduct($order_id, $product_id, $user_id)) {
            $errors[] = "Bạn đã thực hiện đánh giá cho sản phẩm này trong đơn hàng này rồi!";
        }

        if (!empty($errors)) {
            return $errors;
        }

        try {
            $query = "INSERT INTO " . $this->table_name . " (order_id, product_id, user_id, rating, comment) 
                      VALUES (:order_id, :product_id, :user_id, :rating, :comment)";
            
            $stmt = $this->conn->prepare($query);

            // Làm sạch nội dung bình luận phòng chống XSS
            $comment = htmlspecialchars(strip_tags(trim($comment)));
            $order_id = intval($order_id);
            $product_id = intval($product_id);
            $user_id = intval($user_id);

            // Bind tham số an toàn bảo mật
            $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
            $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return ["Lỗi hệ thống database: " . $e->getMessage()];
        }
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Kiểm tra xem người dùng đã đánh giá sản phẩm cụ thể trong đơn hàng này chưa
     */
    public function hasUserReviewedProduct($order_id, $product_id, $user_id)
    {
        try {
            $query = "SELECT id FROM " . $this->table_name . " 
                      WHERE order_id = :order_id AND product_id = :product_id AND user_id = :user_id LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_OBJ) ? true : false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Lấy danh sách đánh giá của một sản phẩm để hiển thị lên trang chi tiết
     */
    public function getReviewsByProductId($product_id)
    {
        try {
            $query = "SELECT r.*, a.username, a.fullname 
                      FROM " . $this->table_name . " r 
                      JOIN accounts a ON r.user_id = a.id 
                      WHERE r.product_id = :product_id 
                      ORDER BY r.id DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Tính trung bình cộng số sao đánh giá của một sản phẩm (để hiển thị dạng 4.8/5 sao)
     */
    public function getAverageRating($product_id)
    {
        try {
            $query = "SELECT AVG(rating) as avg_rating, COUNT(id) as total_reviews 
                      FROM " . $this->table_name . " 
                      WHERE product_id = :product_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_OBJ);
            return [
                'rating' => $result->avg_rating ? round($result->avg_rating, 1) : 0,
                'count' => $result->total_reviews ?? 0
            ];
        } catch (Exception $e) {
            return ['rating' => 0, 'count' => 0];
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Lấy tất cả các đánh giá sản phẩm để dễ dàng quản lý
     */
    public function getAllReviews()
    {
        try {
            $query = "SELECT r.*, a.username, a.fullname, p.name as product_name 
                      FROM " . $this->table_name . " r 
                      JOIN accounts a ON r.user_id = a.id 
                      JOIN products p ON r.product_id = p.id 
                      ORDER BY r.id DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Xóa đánh giá không phù hợp hoặc vi phạm chính sách
     */
    public function deleteReview($id)
    {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}