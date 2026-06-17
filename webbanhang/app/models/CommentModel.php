<?php

class CommentModel
{
    private $conn;
    private $table_name = "comments"; // Tên bảng lưu bình luận trong Database

    // Hàm khởi tạo nhận kết nối từ Database chuyển vào
    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Khách hàng gửi bình luận mới về sản phẩm (Mục 2.6)
     */
    public function addComment($product_id, $user_id, $content)
    {
        $errors = [];
        if (empty(trim($content))) {
            $errors[] = "Nội dung bình luận không được để trống!";
        }

        if (!empty($errors)) {
            return $errors;
        }

        try {
            $query = "INSERT INTO " . $this->table_name . " (product_id, user_id, content) 
                      VALUES (:product_id, :user_id, :content)";
            
            $stmt = $this->conn->prepare($query);

            // Làm sạch dữ liệu để chống tấn công XSS
            $content = htmlspecialchars(strip_tags(trim($content)));
            $product_id = intval($product_id);
            $user_id = intval($user_id);

            // Bind tham số an toàn chống SQL Injection
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->bindParam(':content', $content, PDO::PARAM_STR);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return ["Lỗi hệ thống database: " . $e->getMessage()];
        }
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT: Lấy danh sách bình luận của một sản phẩm cụ thể để hiển thị cho khách xem
     * Hàm này thực hiện JOIN với bảng accounts để lấy tên hiển thị (username hoặc fullname) của người bình luận
     */
    public function getCommentsByProductId($product_id)
    {
        try {
            $query = "SELECT c.*, a.username, a.fullname 
                      FROM " . $this->table_name . " c 
                      JOIN accounts a ON c.user_id = a.id 
                      WHERE c.product_id = :product_id 
                      ORDER BY c.id DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Lấy tất cả bình luận trong hệ thống để quản lý (Mục 2.6)
     * JOIN với bảng accounts và products để hiển thị rõ: Ai bình luận, nội dung gì, ở sản phẩm nào
     */
    public function getAllComments()
    {
        try {
            $query = "SELECT c.*, a.username, a.fullname, p.name as product_name 
                      FROM " . $this->table_name . " c 
                      JOIN accounts a ON c.user_id = a.id 
                      JOIN products p ON c.product_id = p.id 
                      ORDER BY c.id DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Quản trị viên phản hồi/trả lời bình luận của khách (Mục 2.6)
     */
    public function replyComment($id, $reply_content)
    {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET reply_content = :reply_content 
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            $reply_content = htmlspecialchars(strip_tags(trim($reply_content)));

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':reply_content', $reply_content, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Quản trị viên xóa bình luận không phù hợp
     */
    public function deleteComment($id)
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