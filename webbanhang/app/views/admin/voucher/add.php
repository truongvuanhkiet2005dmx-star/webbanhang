<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container my-5 text-white animate__animated animate__fadeIn" style="max-width: 600px;">
    <div class="card border-0 shadow-lg p-4 rounded-4" style="background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(255, 193, 7, 0.1) !important;">
        <h3 class="text-warning border-bottom border-secondary border-opacity-25 pb-3 mb-4 text-center fw-bold">
            <i class="fa-solid fa-ticket-simple me-2"></i>THÊM MÃ VOUCHER MỚI
        </h3>

        <?php if (!empty($errors) && is_array($errors)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger mb-4 p-3 rounded-3">
                <div class="d-flex align-items-center mb-1 fw-bold">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <span>Ràng buộc dữ liệu chưa khớp:</span>
                </div>
                <ul class="mb-0 ps-3 small">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/webbanhang/index.php?url=admin/voucherSave" method="POST">
            
            <!-- Ô Nhập Mã Code -->
            <div class="mb-4 text-start">
                <label for="code" class="form-label fw-semibold text-white-50 ps-1">Ký hiệu mã giảm giá (Code)</label>
                <div class="input-group">
                    <span class="input-group-text border-secondary text-white-50" style="background-color: #0f172a; border-right: none;">
                        <i class="fa-solid fa-font"></i>
                    </span>
                    <input type="text" 
                           class="form-control text-white font-monospace text-uppercase" 
                           id="code" 
                           name="code" 
                           placeholder="Ví dụ: VOUCHERQUY3" 
                           value="<?php echo htmlspecialchars($_POST['code'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                           required 
                           style="background-color: #0f172a !important; border-color: #495057; border-radius: 0 10px 10px 0;">
                </div>
                <small class="text-muted d-block mt-1 ps-1">Mã viết liền không dấu, viết hoa để tăng tính thẩm mỹ.</small>
            </div>

            <div class="mb-4 text-start">
                <label for="discount_percentage" class="form-label fw-semibold text-white-50 ps-1">Mức giảm giá (%)</label>
                <div class="input-group">
                    <span class="input-group-text border-secondary text-white-50" style="background-color: #0f172a; border-right: none;">
                        <i class="fa-solid fa-percent"></i>
                    </span>
                    <input type="number" 
                           class="form-control text-white" 
                           id="discount_percentage" 
                           name="discount_percentage" 
                           min="1" 
                           max="100" 
                           placeholder="Nhập giá trị từ 1 đến 100" 
                           value="<?php echo htmlspecialchars($_POST['discount_percentage'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                           required 
                           style="background-color: #0f172a !important; border-color: #495057; border-radius: 0 10px 10px 0;">
                </div>
            </div>

            <div class="mb-4 text-start">
                <label for="expiry_date" class="form-label fw-semibold text-white-50 ps-1">Hạn sử dụng</label>
                <div class="input-group">
                    <span class="input-group-text border-secondary text-white-50" style="background-color: #0f172a; border-right: none;">
                        <i class="fa-solid fa-calendar-day"></i>
                    </span>
                    <input type="date" 
                           class="form-control text-white" 
                           id="expiry_date" 
                           name="expiry_date" 
                           value="<?php echo htmlspecialchars($_POST['expiry_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                           required 
                           style="background-color: #0f172a !important; border-color: #495057; border-radius: 0 10px 10px 0;">
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-end border-top border-secondary border-opacity-10 pt-4 mt-4">
                <a href="/webbanhang/index.php?url=admin/voucher" class="btn btn-outline-secondary px-4 rounded-pill">
                    Hủy bỏ
                </a>
                <button type="submit" class="btn btn-warning px-4 fw-bold text-dark rounded-pill shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Lưu Voucher
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>