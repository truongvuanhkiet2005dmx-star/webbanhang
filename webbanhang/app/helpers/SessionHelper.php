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
        return isset($_SESSION['username']) && !empty($_SESSION['username']);
    }

    /**
     * 3. Kiểm tra tài khoản có phải Admin không
     * @return bool
     */
    public static function isAdmin() {
        self::start();
        // ĐÃ SỬA: Kiểm tra đồng bộ cả kiểu số nguyên 1 và chuỗi 'admin' cho an toàn tuyệt đối
        if (!self::isLoggedIn()) return false;
        $role = $_SESSION['role'] ?? 0;
        return ($role === 'admin' || $role === 1);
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
     * ĐÃ SỬA: Chống vòng lặp vô hạn khi đang ở sẵn luồng account (login/register/save/checkLogin)
     */
    public static function requireLogin() {
        self::start();
        
        // Lấy thông tin URL hiện tại từ query string
        $currentUrl = $_GET['url'] ?? '';
        
        // BẮT BUỘC CHẶN: Nếu đang đứng ở phân hệ tài khoản thì không được ép điều hướng nữa!
        if (strpos($currentUrl, 'account/') !== false || $currentUrl === 'account') {
            return; 
        }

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
     */
    public static function setFlash($key, $message) {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * 8. Hiển thị thông báo Flash ngoài View rồi xóa luôn để F5 không bị lặp lại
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
?>