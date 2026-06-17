<?php
class CategoryModel
{
    private $conn;
    // ĐÃ SỬA: Giữ nguyên tên bảng 'categories' chuẩn hóa trong database my_store
    private $table_name = "categories";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 1. Lấy danh sách tất cả danh mục (ĐÃ XÓA description)
    public function getCategories()
    {
        $query = "SELECT id, name FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 2. Lấy thông tin 1 danh mục theo ID (ĐÃ XÓA description)
    public function getCategoryById($id)
    {
        $query = "SELECT id, name FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 3. Thêm danh mục mới (ĐÃ XÓA description)
    public function addCategory($name)
    {
        $errors = [];
        if (empty(trim($name))) {
            $errors['name'] = 'Tên danh mục không được để trống';
        }

        if (count($errors) > 0) {
            return $errors; 
        }

        $query = "INSERT INTO " . $this->table_name . " (name) VALUES (:name)";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu đầu vào chống XSS
        $name = htmlspecialchars(strip_tags(trim($name)));

        $stmt->bindParam(':name', $name, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 4. Cập nhật thông tin danh mục (ĐÃ XÓA description)
    public function updateCategory($id, $name)
    {
        $errors = [];
        if (empty(trim($name))) {
            $errors['name'] = 'Tên danh mục không được để trống';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $query = "UPDATE " . $this->table_name . " SET name = :name WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $id = intval($id);
        $name = htmlspecialchars(strip_tags(trim($name)));

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);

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

        $id = intval($id);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>