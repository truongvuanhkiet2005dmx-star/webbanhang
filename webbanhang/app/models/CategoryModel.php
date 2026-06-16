<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 1. Lấy danh sách tất cả danh mục (Dạng Object)
    public function getCategories()
    {
        $query = "SELECT id, name, description FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 2. Lấy thông tin 1 danh mục theo ID (Phục vụ cho trang Edit và Show)
    public function getCategoryById($id)
    {
        $query = "SELECT id, name, description FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 3. Thêm danh mục mới
    public function addCategory($name, $description)
    {
        $errors = [];
        if (empty(trim($name))) {
            $errors['name'] = 'Tên danh mục không được để trống';
        }
        if (empty(trim($description))) {
            $errors['description'] = 'Mô tả danh mục không được để trống';
        }

        if (count($errors) > 0) {
            return $errors; 
        }

        $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu đầu vào chống XSS
        $name = htmlspecialchars(strip_tags(trim($name)));
        $description = htmlspecialchars(strip_tags(trim($description)));

        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 4. Cập nhật thông tin danh mục (ĐÃ SỬA LỖI ÉP KIỂU ID VÀ BỔ SUNG VALIDATION)
    public function updateCategory($id, $name, $description)
    {
        // Bổ sung kiểm tra dữ liệu trống khi sửa danh mục
        $errors = [];
        if (empty(trim($name))) {
            $errors['name'] = 'Tên danh mục không được để trống';
        }
        if (empty(trim($description))) {
            $errors['description'] = 'Mô tả danh mục không được để trống';
        }

        if (count($errors) > 0) {
            return $errors; // Trả về mảng lỗi giống như hàm addCategory
        }

        $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // ĐÃ SỬA: Ép kiểu ID về dạng số nguyên thuần túy
        $id = intval($id);
        $name = htmlspecialchars(strip_tags(trim($name)));
        $description = htmlspecialchars(strip_tags(trim($description)));

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 5. Xóa danh mục theo ID
    public function deleteCategory($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // ĐÃ SỬA: Ép kiểu số nguyên cho ID an toàn hơn
        $id = intval($id);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>