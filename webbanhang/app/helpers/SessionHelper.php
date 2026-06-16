<?php

class SessionHelper {
    
    /**
     * 1. Hàm tự động bật session nếu chưa bật
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * 2. Kiểm tra người dùng đã đăng nhập chưa
     * @return bool
     */
    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['username']);
    }

    /**
     * 3. Kiểm tra tài khoản có phải Admin không
     * @return bool
     */
    public static function isAdmin() {
        self::start();
        return isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /**
     * 4. Lấy nhanh tên đăng nhập hiện tại để hiển thị trên Header/Navbar
     * @return string
     */
    public static function getUsername() {
        self::start();
        return $_SESSION['username'] ?? 'Khách';
    }

    /**
     * 5. Chặn truy cập nhanh: Nếu chưa đăng nhập thì đá văng về trang Login
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }
    }

    /**
     * 6. Chặn quyền Admin: Nếu không phải Admin thì báo lỗi hoặc đá về trang chủ
     */
    public static function requireAdmin() {
        self::start();
        if (!self::isAdmin()) {
            http_response_code(403);
            die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                    <h2 style='color:#dc3545;'>403 - TRUY CẬP BỊ TỪ CHỐI</h2>
                    <p>Bạn không có quyền quản trị để vào khu vực này.</p>
                    <a href='/webbanhang/index.php?url=product'>Quay lại trang chủ</a>
                 </div>");
        }
    }

    /**
     * 7. Tạo thông báo nhanh (Flash Message) xuất hiện 1 lần khi Thêm/Sửa/Xóa thành công
     * @param string $key Tên loại thông báo (ví dụ: 'success', 'danger')
     * @param string $message Nội dung thông báo
     */
    public static function setFlash($key, $message) {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * 8. Hiển thị thông báo Flash ngoài View rồi xóa luôn để F5 không bị lặp lại
     * @param string $key
     * @return string|null
     */
    public static function getFlash($key) {
        self::start();
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]); // Đọc xong xóa liền
            return $message;
        }
        return null;
    }
}