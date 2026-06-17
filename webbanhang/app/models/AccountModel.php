<?php
class AccountModel
{
    private $conn;
    // ĐÃ SỬA: Đổi tên bảng từ 'users' sang đúng tên bảng 'accounts' trong database my_store
    private $table_name = "accounts";

    // ĐÃ SỬA: Nhận kết nối $db trực tiếp từ Controller truyền sang cho đúng chuẩn MVC
    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Lấy cấu hình SMTP an toàn
     */
    public function getSystemConfigs() {
        $configs = [];
        try {
            $query = "SELECT config_key, config_value FROM system_configs";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $configs[$row['config_key']] = $row['config_value'];
            }
        } catch (Exception $e) {
            // Nếu lỗi bảng hoặc lỗi DB thì trả về mảng rỗng để Controller tự xử lý phòng hờ
            return [];
        }
        return $configs;
    }

    public function getAccountByUsername($username)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updatePasswordWithoutToken($email, $newPassword) {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE email = :email";
        $hashed_password = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // ĐÃ SỬA: Đổi giá trị mặc định của $role từ chuỗi "user" sang số nguyên 0 (Khách hàng)
    public function save($username, $email, $password, $role = 0)
    {
        $query = "INSERT INTO " . $this->table_name . " (username, email, password, role) VALUES (:username, :email, :password, :role)";
        $stmt = $this->conn->prepare($query);
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
        $stmt->bindParam(':role', $role, PDO::PARAM_INT); // Ép kiểu số nguyên INT
        return $stmt->execute();
    }

    public function updateProfileInfo($email, $fullname, $phone, $address) {
        // ĐÃ SỬA: Đổi tên bảng thành accounts cho đồng bộ
        $query = "UPDATE " . $this->table_name . " SET fullname = :fullname, phone = :phone, address = :address WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':email', $email);
        
        return $stmt->execute();
    }
}
?>