<?php

class VoucherModel
{
    private $conn;
    private $table_name = "vouchers"; // Tên bảng trong Database của nhóm

    // Hàm khởi tạo nhận kết nối từ Database chuyển vào
    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * 🌍 CHỨC NĂNG CLIENT + ADMIN: Lấy danh sách tất cả các Voucher
     */
    public function getVouchers()
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Thêm mới một Voucher (Mục 2.11 trong báo cáo mẫu)
     */
    public function addVoucher($code, $discount_percentage, $expiry_date)
    {
        // 1. Kiểm tra ràng buộc dữ liệu đầu vào cơ bản
        $errors = [];
        if (empty(trim($code))) {
            $errors[] = "Mã voucher không được để trống!";
        }
        if ($discount_percentage <= 0 || $discount_percentage > 100) {
            $errors[] = "Phần trăm giảm giá phải nằm trong khoảng từ 1% đến 100%!";
        }
        if (empty($expiry_date)) {
            $errors[] = "Vui lòng chọn ngày hết hạn cho voucher!";
        }

        // Nếu dính lỗi ràng buộc, trả về mảng lỗi để hiển thị ra giao diện add.php
        if (!empty($errors)) {
            return $errors;
        }

        // 2. Tiến hành ghi dữ liệu vào Database nếu hợp lệ
        try {
            $query = "INSERT INTO " . $this->table_name . " (code, discount_percentage, expiry_date) 
                      VALUES (:code, :discount_percentage, :expiry_date)";
            
            $stmt = $this->conn->prepare($query);

            // Làm sạch dữ liệu trước khi nạp
            $code = htmlspecialchars(strip_tags(trim($code)));
            $discount_percentage = intval($discount_percentage);

            // Bind các tham số bảo mật phòng chống SQL Injection
            $stmt->bindParam(':code', $code);
            $stmt->bindParam(':discount_percentage', $discount_percentage);
            $stmt->bindParam(':expiry_date', $expiry_date);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return ["Lỗi hệ thống database: " . $e->getMessage()];
        }
    }

    /**
     * 🛡️ CHỨC NĂNG ADMIN: Xóa bỏ một Voucher khỏi hệ thống
     */
    public function deleteVoucher($id)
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

    /**
     * 🌍 CHỨC NĂNG CLIENT: Kiểm tra tính hợp lệ của Voucher khi khách áp dụng (Mục 2.4)
     * Trả về đối tượng voucher nếu hợp lệ, trả về false nếu sai mã hoặc hết hạn
     */
    public function checkValidVoucher($code)
    {
        try {
            // Tìm voucher khớp mã code và ngày hết hạn phải lớn hơn hoặc bằng ngày giờ hiện tại
            $query = "SELECT * FROM " . $this->table_name . " 
                      WHERE code = :code AND expiry_date >= CURRENT_DATE LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $code = htmlspecialchars(strip_tags(trim($code)));
            $stmt->bindParam(':code', $code);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_OBJ); // Trả về thông tin voucher hoặc false
        } catch (Exception $e) {
            return false;
        }
    }
}