<?php
class Database {
    // ÉP VỀ ĐÚNG MÔI TRƯỜNG THỰC TẾ: localhost và cổng 3306
    private $host = "localhost";
    private $port = "3306"; 
    private $db_name = "my_store";
    private $username = "root";
    private $password = ""; // Để trống mật khẩu theo chuẩn XAMPP của bạn
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, // Đồng bộ trả về Object cho các Model
            ];

            // Chuỗi kết nối DSN đồng bộ cổng 3306 và gộp luôn charset vào cho gọn
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

        } catch(PDOException $exception) {
            // Ghi lỗi thật vào log hệ thống để lập trình viên kiểm tra khi cần
            error_log($exception->getMessage());
            
            // Chỉ hiển thị thông báo an toàn ra ngoài màn hình, tránh bị hack lộ thông tin
            die("Lỗi hệ thống: Hiện tại không thể kết nối tới cơ sở dữ liệu. Vui lòng kiểm tra lại XAMPP!");
        }

        return $this->conn;
    }
}
?>