<?php 
// Nạp header dùng chung của hệ thống một cách an toàn và chính xác
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<style>
    /* Custom CSS tạo độ sâu bọc viền phát sáng cho form đăng ký */
    .register-card {
        background-color: #1e293b !important; /* Đồng bộ nền card với Profile */
        border: 1px solid #334155 !important;
        border-radius: 20px;
    }

    .register-input {
        background-color: #0f172a !important; /* Nền tối sâu thẳm */
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 30px !important;
        padding: 12px 20px !important;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .register-input:focus {
        border-color: #ffc107 !important; /* Hiệu ứng focus vàng hổ phách */
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.2) !important;
        outline: none;
    }

    .btn-submit-register {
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

    .btn-submit-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
    }
</style>

<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card register-card text-white shadow-lg p-3">
                <div class="card-body p-4 p-md-5 text-center">

                    <form action="/webbanhang/index.php?url=account/save" method="post">

                        <div class="mb-4">
                            <!-- Đổi Đăng ký sang màu vàng cảnh báo/vàng hổ phách đồng bộ thương hiệu -->
                            <h2 class="fw-bold mb-2 text-uppercase tracking-wide text-warning">ĐĂNG KÝ</h2>
                            <p class="text-white-50 small">Điền thông tin bên dưới để trở thành thành viên của cửa hàng!</p>
                        </div>

                        <!-- Bảng hiển thị lỗi đăng ký định dạng mờ đẹp mắt -->
                        <?php if (!empty($errors) && is_array($errors)): ?>
                            <div class="alert alert-danger bg-danger bg-opacity-15 border-danger text-danger text-start mb-4 p-3 rounded-3" role="alert">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    <strong>Không thể đăng ký:</strong>
                                </div>
                                <ul class="mb-0 ps-3 small">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Ô Tên tài khoản -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2" for="username">Tên tài khoản (Username)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <input type="text" 
                                       id="username" 
                                       name="username" 
                                       class="form-control register-input" 
                                       placeholder="Nhập tên tài khoản" 
                                       value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Ô Địa chỉ Email -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2" for="email">Địa chỉ Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       class="form-control register-input" 
                                       placeholder="vi-du@email.com" 
                                       value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Ô Mật khẩu -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2" for="password">Mật khẩu bảo mật</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="form-control register-input" 
                                       placeholder="Tối thiểu 8 ký tự" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Ô Xác nhận mật khẩu -->
                        <div class="mb-4 text-start">
                            <label class="form-label text-white-50 small fw-semibold ps-2" for="confirmpassword">Xác nhận mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <input type="password" 
                                       id="confirmpassword" 
                                       name="confirmpassword" 
                                       class="form-control register-input" 
                                       placeholder="Nhập lại mật khẩu" 
                                       required 
                                       style="border-radius: 0 30px 30px 0 !important;" />
                            </div>
                        </div>

                        <!-- Nút gửi đăng ký -->
                        <button class="btn btn-submit-register w-100 mb-4" type="submit">
                            <i class="fa-solid fa-user-plus me-2"></i>TẠO TÀI KHOẢN MỚI
                        </button>

                        <div class="border-top border-secondary border-opacity-25 pt-4">
                            <p class="mb-0 text-white-50 small">Bạn đã có tài khoản rồi? 
                                <a href="/webbanhang/index.php?url=account/login" class="text-warning fw-bold text-decoration-none">Đăng nhập ngay</a>
                            </p>
                        </div>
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