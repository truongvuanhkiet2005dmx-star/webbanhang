<?php 
// Nạp header dùng chung của hệ thống (đã có sẵn thư viện Bootstrap 5 và FontAwesome)
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container d-flex justify-content-center align-items-center py-5 animate__animated animate__fadeIn" style="min-height: 70vh;">
    <div class="card bg-dark border-secondary p-4 p-md-5 rounded-3 shadow-lg" style="width: 100%; max-width: 480px; background-color: #1e293b !important;">
        
        <div class="text-center mb-4">
            <div class="d-inline-flex p-3 rounded-circle bg-warning bg-opacity-10 text-warning mb-3">
                <i class="fa-solid fa-key fa-2x"></i>
            </div>
            <h2 class="text-warning fw-bold mb-1">Quên Mật Khẩu</h2>
        </div>

        <!-- Khối hiển thị thông báo lỗi từ Controller -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <div><?= htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <!-- Khối hiển thị thông báo thành công và yêu cầu check email -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success bg-success bg-opacity-15 border-success text-success p-3 rounded-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-2"></i>
                <div><?= htmlspecialchars($success); ?></div>
            </div>
            <div class="text-center text-white-50 small mb-4">
                <i class="fa-solid fa-envelope-open-text fa-3x mb-3 d-block text-info"></i>
                Hệ thống đã gửi liên kết khôi phục mật khẩu. Vui lòng kiểm tra hộp thư đến (hoặc thư rác) trong email của bạn.
            </div>
        <?php else: ?>
            <div class="text-center text-white-50 small mb-4">
                Nhập địa chỉ email tài khoản đã đăng ký của bạn bên dưới. Chúng tôi sẽ gửi một liên kết an toàn để đặt lại mật khẩu mới.
            </div>

            <!-- Form gửi yêu cầu lấy lại mật khẩu -->
            <form action="/webbanhang/index.php?url=account/sendresetlink" method="POST">
                <div class="mb-4">
                    <label for="email" class="form-label text-white-50 fw-semibold">Địa chỉ Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary bg-opacity-10 border-secondary text-white-50">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control bg-dark border-secondary text-white" 
                               placeholder="vi_du@example.com" 
                               required 
                               autocomplete="off"
                               style="background-color: #0f172a !important;">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-warning w-100 fw-bold py-2.5 text-dark text-uppercase tracking-wider shadow">
                    <i class="fa-solid fa-paper-plane me-2"></i>Cấp lại mật khẩu
                </button>
            </form>
        <?php endif; ?>

        <!-- Đường dẫn quay lại màn hình Đăng nhập -->
        <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
            <a href="/webbanhang/index.php?url=account/login" class="text-warning text-decoration-none small fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại đăng nhập
            </a>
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