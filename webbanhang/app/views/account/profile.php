<?php 
// Nạp header dùng chung của hệ thống (đã có sẵn thư viện Bootstrap 5 và FontAwesome)
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<style>
    /* CSS Tùy biến đồng bộ hóa tông tối cao cấp cho trang cá nhân */
    .profile-card {
        background-color: #1e293b !important; /* Màu nền card dark */
        border: 1px solid #334155 !important;
        border-radius: 16px;
    }
    
    .sidebar-btn-custom {
        display: block;
        width: 100%;
        padding: 12px 20px;
        margin: 12px 0;
        background-color: #0f172a;
        color: #f8fafc;
        border: 1px solid #334155;
        border-radius: 30px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .sidebar-btn-custom:hover {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        border-color: transparent;
        color: #0f172a !important;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        transform: translateY(-2px);
    }

    /* 🌟 NÚT THANH TOÁN GIỎ HÀNG NHANH PHÁT SÁNG EMERALD */
    .btn-checkout-quick {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        border-color: transparent !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3) !important;
    }
    
    .btn-checkout-quick:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5) !important;
        transform: translateY(-2px);
        color: #ffffff !important;
    }
    
    .profile-input {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 30px !important;
        padding: 12px 20px !important;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    
    .profile-input:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.15) !important;
        outline: none;
    }
    
    .profile-input:disabled {
        background-color: #1e293b !important;
        color: #64748b !important;
        cursor: not-allowed;
    }
    
    .btn-submit-profile {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
        color: #0f172a !important;
        border: none !important;
        padding: 12px 40px !important;
        border-radius: 30px !important;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2);
    }
    
    .btn-submit-profile:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
    }
</style>

<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row g-4">
        
        <!-- 1. CỘT TRÁI: SIDEBAR THÔNG TIN NHANH -->
        <div class="col-lg-4">
            <div class="card profile-card p-4 text-center h-100 shadow-lg">
                <div class="avatar-box mb-4">
                    <div class="position-relative d-inline-block">
                        <img src="https://placehold.co/150x150/1e293b/ffc107?text=User" 
                             alt="Avatar" 
                             class="rounded-circle border border-3 border-warning shadow-sm" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                        <span class="position-absolute bottom-0 end-0 bg-warning p-2 rounded-circle border border-2 border-dark text-dark" style="font-size: 0.8rem; cursor: pointer;" title="Thay ảnh đại diện">
                            <i class="fa-solid fa-camera"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 fw-bold text-warning mb-1"><?= htmlspecialchars($user->username ?? 'Khách Hàng') ?></h4>
                    <p class="text-white-50 small mb-0"><i class="fa-regular fa-envelope me-1"></i><?= htmlspecialchars($user->email ?? 'chua_cap_nhat@email.com') ?></p>
                </div>
                
                <hr class="border-secondary border-opacity-25 my-4">
                
                <!-- 🌟 Nút thanh toán nhanh nếu giỏ hàng đang có sản phẩm -->
                <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <a href="/webbanhang/index.php?url=product/checkout" class="sidebar-btn-custom btn-checkout-quick">
                        <i class="fa-solid fa-credit-card me-2"></i>Thanh toán giỏ hàng ngay
                    </a>
                <?php endif; ?>

                <a href="/webbanhang/index.php?url=product/orderHistory" class="sidebar-btn-custom">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch sử mua hàng
                </a>
                <a href="/webbanhang/index.php?url=account/forgotpassword" class="sidebar-btn-custom">
                    <i class="fa-solid fa-shield-halved me-2"></i>Thay đổi mật khẩu
                </a>
            </div>
        </div>

        <!-- 2. CỘT PHẢI: CHI TIẾT THÔNG TIN CÁ NHÂN -->
        <div class="col-lg-8">
            <div class="card profile-card p-4 p-md-5 h-100 shadow-lg text-start">
                <h3 class="text-warning fw-bold mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <i class="fa-solid fa-id-card-pin me-2"></i>HỒ SƠ CỦA BẠN
                </h3>

                <!-- Hiển thị thông báo cập nhật thành công nếu có -->
                <?php if(!empty($_SESSION['success_profile'])): ?>
                    <div class="alert alert-success bg-success bg-opacity-15 border-success text-success p-3 rounded-3 mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <div><?= $_SESSION['success_profile']; unset($_SESSION['success_profile']); ?></div>
                    </div>
                <?php endif; ?>

                <form action="/webbanhang/index.php?url=account/updateprofile" method="POST">
                    
                    <!-- Ô Họ và tên -->
                    <div class="mb-4">
                        <label class="form-label text-white-50 fw-semibold small mb-2">Họ và tên</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                <i class="fa-solid fa-user-tag"></i>
                            </span>
                            <input type="text" 
                                   name="fullname" 
                                   class="form-control profile-input" 
                                   value="<?= htmlspecialchars($user->fullname ?? '') ?>" 
                                   placeholder="Ví dụ: Nguyễn Văn A" 
                                   style="border-radius: 0 30px 30px 0 !important;">
                        </div>
                    </div>

                    <!-- Ô Số điện thoại -->
                    <div class="mb-4">
                        <label class="form-label text-white-50 fw-semibold small mb-2">Số điện thoại liên lạc</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="tel" 
                                   name="phone" 
                                   class="form-control profile-input" 
                                   value="<?= htmlspecialchars($user->phone ?? '') ?>" 
                                   placeholder="Ví dụ: 0987654321" 
                                   style="border-radius: 0 30px 30px 0 !important;">
                        </div>
                    </div>

                    <!-- Ô Địa chỉ email không sửa -->
                    <div class="mb-4">
                        <label class="form-label text-white-50 fw-semibold small mb-2">Địa chỉ Email đăng ký (Mặc định)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                <i class="fa-solid fa-envelope-shield"></i>
                            </span>
                            <input type="email" 
                                   class="form-control profile-input" 
                                   value="<?= htmlspecialchars($user->email ?? '') ?>" 
                                   disabled 
                                   style="border-radius: 0 30px 30px 0 !important;">
                        </div>
                        <span class="text-white-50 d-block mt-2" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-circle-info text-info me-1"></i>Email này được sử dụng làm thông tin xác thực tài khoản chính và không thể thay đổi.
                        </span>
                    </div>

                    <!-- Ô Địa chỉ thường trú -->
                    <div class="mb-5">
                        <label class="form-label text-white-50 fw-semibold small mb-2">Địa chỉ thường trú nhận hàng</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-50" style="border-radius: 30px 0 0 30px; border-right: none;">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </span>
                            <input type="text" 
                                   name="address" 
                                   class="form-control profile-input" 
                                   value="<?= htmlspecialchars($user->address ?? '') ?>" 
                                   placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." 
                                   style="border-radius: 0 30px 30px 0 !important;">
                        </div>
                    </div>

                    <!-- Nút gửi cập nhật thông tin -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-submit-profile">
                            <i class="fa-solid fa-circle-check me-2"></i>CẬP NHẬT HỒ SƠ
                        </button>
                    </div>
                </form>
            </div>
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