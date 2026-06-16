<?php
class Database {
    private $host = "localhost";
    private $db_name = "my_store"; // Đảm bảo đã tạo database này trong phpMyAdmin
    private $username = "root";
    private $password = ""; // Mặc định XAMPP để trống
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Thiết lập chuỗi kết nối PDO
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", $this->username, $this->password);
            
            // Cấu hình PDO ném ngoại lệ (Exception) khi gặp lỗi truy vấn SQL để dễ debug
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Cấu hình trả về dữ liệu dạng Object mặc định để đồng bộ với code xử lý của bạn
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

        } catch(PDOException $exception) {
            // Thay vì dùng echo làm vỡ giao diện, ta dùng die để dừng luồng và báo lỗi rõ ràng
            die("Lỗi kết nối cơ sở dữ liệu: " . $exception->getMessage());
        }

        return $this->conn;
    }
}