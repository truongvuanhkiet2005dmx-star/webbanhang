<?php

class BaseAdminController {
    public function __construct() {
        // Tự động kích hoạt Session nếu hệ thống chưa mở
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // CHỐT CHẶN BẢO MẬT TẬP TRUNG: 
        // Nếu không tồn tại quyền HOẶC quyền khác 1 (không phải Admin)
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            // Lập tức chặn đứng và đá ngược ra trang đăng nhập công khai
            header('Location: /webbanhang/index.php?url=account/login');
            exit;
        }
    }
}