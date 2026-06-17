<?php 
// Nạp header dùng chung của hệ thống (đã có sẵn thư viện Bootstrap 5 và FontAwesome)
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container d-flex justify-content-center align-items-center py-5 animate__animated animate__fadeIn" style="min-height: 75vh;">
    <div class="card bg-dark border-secondary p-4 p-md-5 rounded-3 shadow-lg" style="width: 100%; max-width: 480px; background-color: #1e293b !important; border-color: #334155 !important;">
        
        <div class="text-center mb-4">
            <div class="d-inline-flex p-3 rounded-circle bg-warning bg-opacity-10 text-warning mb-3">
                <i class="fa-solid fa-user-lock fa-2x"></i>
            </div>
            <h2 class="text-warning fw-bold mb-1 text-uppercase tracking-wider">Đăng Nhập</h2>
            <p class="text-white-50 small">Vui lòng nhập tài khoản và mật khẩu của bạn để tiếp tục mua sắm!</p>
        </div>

        <!-- Khối hiển thị thông báo lỗi đăng nhập nếu có -->
        <?php if (isset($errors['login'])): ?>
            <div class="alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <div class="small fw-semibold"><?php echo htmlspecialchars($errors['login']); ?></div>
            </div>
        <?php endif; ?>

        <!-- Form gửi dữ liệu xác thực -->
        <form action="/webbanhang/index.php?url=account/checklogin" method="POST">
            <!-- 1. Ô Tên tài khoản -->
            <div class="mb-4">
                <label for="username" class="form-label text-white-50 fw-semibold small">Tên tài khoản</label>
                <div class="input-group">
                    <span class="input-group-text bg-secondary bg-opacity-10 border-secondary text-white-50" style="border-color: #334155 !important;">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="form-control bg-dark border-secondary text-white" 
                           placeholder="Nhập tên tài khoản" 
                           value="<?php echo htmlspecialchars($username ?? ''); ?>" 
                           required 
                           autocomplete="off"
                           style="background-color: #0f172a !important; border-color: #334155 !important;">
                </div>
            </div>

            <!-- 2. Ô Mật khẩu -->
            <div class="mb-3">
                <label for="password" class="form-label text-white-50 fw-semibold small">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text bg-secondary bg-opacity-10 border-secondary text-white-50" style="border-color: #334155 !important;">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control bg-dark border-secondary text-white" 
                           placeholder="Nhập mật khẩu" 
                           required 
                           style="background-color: #0f172a !important; border-color: #334155 !important;">
                </div>
            </div>

            <!-- 3. Liên kết Quên mật khẩu -->
            <div class="text-end mb-4">
                <a href="/webbanhang/index.php?url=account/forgotpassword" class="text-warning text-decoration-none small fw-semibold">
                    Quên mật khẩu?
                </a>
            </div>

            <!-- Nút submit đăng nhập phát sáng vàng -->
            <button type="submit" class="btn btn-warning w-100 fw-bold py-2.5 text-dark text-uppercase tracking-wider shadow mb-4">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Đăng Nhập
            </button>

            <!-- Đăng nhập bằng bên thứ 3 (Mạng xã hội) -->
            <div class="text-center mb-4">
                <span class="text-white-50 small d-block mb-3">Hoặc đăng nhập nhanh bằng:</span>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#!" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; border-color: #334155 !important;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#!" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; border-color: #334155 !important;">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#!" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 42px; height: 42px; border-color: #334155 !important;">
                        <i class="fab fa-apple"></i>
                    </a>
                </div>
            </div>
        </form>

        <!-- Chuyển hướng nhanh sang Đăng ký -->
        <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25" style="border-color: #334155 !important;">
            <p class="mb-0 text-white-50 small">
                Bạn chưa có tài khoản? 
                <a href="/webbanhang/index.php?url=account/register" class="text-warning text-decoration-none fw-bold ms-1">
                    Đăng ký ngay
                </a>
            </p>
        </div>
    </div>
</div>

<?php 
// Nạp footer dùng chung để đóng các thẻ div, body, html đã mở từ header
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>