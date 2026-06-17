<?php 
// Nạp header dùng chung của hệ thống một cách an toàn và tránh lỗi đường dẫn tuyệt đối
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<style>
    /* CSS đồng bộ tuyệt đối với form Đăng ký trên Canvas */
    .reset-card {
        background-color: #1e293b !important;
        border: 1px solid #334155 !important;
        border-radius: 20px;
    }

    .reset-input {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 30px !important;
        padding: 12px 20px !important;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .reset-input:focus {
        border-color: #ffc107 !important; /* Ánh vàng hổ phách */
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.2) !important;
        outline: none;
    }

    .btn-submit-reset {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
        color: #0f172a !important;
        border: none !important;
        padding: 14px 20px !important;
        border-radius: 30px !important;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2);
    }

    .btn-submit-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
    }
</style>

<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card reset-card text-white shadow-lg p-3">
                <div class="card-body p-4 p-md-5 text-center">

                    <?php 
                        // Giữ nguyên logic xử lý định tuyến URL động cực thông minh của nhóm bạn
                        if (isset($is_direct_change) && $is_direct_change === true) {
                            $actionUrl = "/webbanhang/index.php?url=product/changepassword";
                        } else {
                            $actionUrl = "/webbanhang/index.php?url=account/resetpassword&token=" . htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES, 'UTF-8');
                        }
                    ?>

                    <form action="<?= $actionUrl ?>" method="post">
                        
                        <div class="mb-4">
                            <h2 class="fw-bold mb-2 text-uppercase tracking-wide text-warning">MẬT KHẨU MỚI</h2>
                            <p class="text-white-50 small">Vui lòng thiết lập mật khẩu bảo mật mới cho tài khoản của bạn</p>
                        </div>

                        <!-- Khối thông báo lỗi được định dạng trong suốt tinh tế -->
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger bg-danger bg-opacity-15 border-danger text-danger text-start mb-4 p-3 rounded-3" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    <strong>Lỗi:</strong>
                                </div>
                                <span class="small mt-1 d-block"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Ô Mật khẩu mới -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2">Mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <input type="password" 
                                       name="password" 
                                       class="form-control reset-input" 
                                       placeholder="Mật khẩu mới (tối thiểu 8 ký tự)" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Ô Xác nhận mật khẩu mới -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2">Xác nhận mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <input type="password" 
                                       name="confirmpassword" 
                                       class="form-control reset-input" 
                                       placeholder="Xác nhận lại mật khẩu mới" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Nút hành động thay đổi mật khẩu -->
                        <button class="btn btn-submit-reset w-100 mb-2" type="submit">
                            <i class="fa-solid fa-lock-open me-2"></i>CẬP NHẬT MẬT KHẨU
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Nạp footer hệ thống khép kín các thẻ HTML
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>