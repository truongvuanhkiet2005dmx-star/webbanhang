<?php

class ProductModel
{
    private $conn;
    private $table_name = "products"; // Tên bảng sản phẩm chuẩn hóa (số nhiều)

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * 🌍 Lấy toàn bộ danh sách sản phẩm (Đã sửa tên bảng LEFT JOIN sang categories)
     */
    public function getProducts()
    {
        // Đã sửa thành LEFT JOIN categories c khớp 100% với phpMyAdmin của Kiệt
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  ORDER BY p.id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 🌍 Lấy thông tin chi tiết một sản phẩm theo ID (Đã sửa tên bảng LEFT JOIN sang categories)
     */
    public function getProductById($id)
    {
        // Đã sửa thành LEFT JOIN categories c khớp 100% với phpMyAdmin của Kiệt
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * 🛡️ Thêm sản phẩm mới
     */
    public function addProduct($name, $description, $price, $category_id, $image = '')
    {
        $errors = [];
        if (empty(trim($name))) {
            $errors['name'] = 'Tên sản phẩm không được để trống';
        }
        if (empty(trim($description))) {
            $errors['description'] = 'Mô tả không được để trống';
        }
        if (!is_numeric($price) || $price < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        try {
            $query = "INSERT INTO " . $this->table_name . " (name, description, price, category_id, image) 
                      VALUES (:name, :description, :price, :category_id, :image)";
            
            $stmt = $this->conn->prepare($query);

            $name = htmlspecialchars(strip_tags(trim($name)));
            $description = htmlspecialchars(strip_tags(trim($description)));
            $price = floatval($price);
            $category_id = !empty($category_id) ? intval($category_id) : null;
            $image = htmlspecialchars(strip_tags(trim($image)));

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->bindParam(':image', $image);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return ['database' => 'Lỗi hệ thống CSDL: ' . $e->getMessage()];
        }
    }

    /**
     * 🛡️ Cập nhật thông tin sản phẩm
     */
    public function updateProduct($id, $name, $description, $price, $category_id, $image = '')
    {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET name = :name, description = :description, price = :price, category_id = :category_id, image = :image 
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);

            $id = intval($id);
            $name = htmlspecialchars(strip_tags(trim($name)));
            $description = htmlspecialchars(strip_tags(trim($description)));
            $price = floatval($price);
            $category_id = !empty($category_id) ? intval($category_id) : null;
            $image = htmlspecialchars(strip_tags(trim($image)));

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->bindParam(':image', $image);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * 🛡️ Xóa sản phẩm theo ID
     */
    public function deleteProduct($id)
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
?>