<?php 
// Nạp Header hệ thống bằng đường dẫn tuyệt đối động an toàn 100% cho mọi cấp độ thư mục
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container-fluid my-5 text-white animate__animated animate__fadeIn" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning fw-bold"><i class="fa-solid fa-ticket me-2"></i>QUẢN LÝ MÃ GIẢM GIÁ (VOUCHER)</h2>
        <a href="/webbanhang/index.php?url=admin/voucherAdd" class="btn btn-warning fw-semibold shadow-sm rounded-pill px-4">
            <i class="fa-solid fa-plus me-1"></i> Tạo mã giảm giá mới
        </a>
    </div>

    <!-- Bảng danh sách hiển thị các mã giảm giá -->
    <div class="table-responsive bg-dark border border-secondary rounded-3 p-3" style="background-color: #1e293b !important; border-color: #334155 !important;">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 10%">ID</th>
                    <th style="width: 30%">Mã CODE</th>
                    <th style="width: 25%">Phần trăm giảm giá</th>
                    <th style="width: 25%">Ngày hết hạn</th>
                    <th style="width: 10%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($vouchers)): ?>
                    <?php foreach ($vouchers as $vc): ?>
                        <tr>
                            <td><?php echo $vc->id; ?></td>
                            <td>
                                <span class="badge bg-info p-2 font-monospace fs-6 text-dark" style="letter-spacing: 0.5px;">
                                    <i class="fa-solid fa-tag me-1"></i><?php echo htmlspecialchars($vc->code, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td class="fw-bold text-success fs-5"><?php echo (int)$vc->discount_percentage; ?>%</td>
                            <td>
                                <?php 
                                    $isExpired = strtotime($vc->expiry_date) < time();
                                    echo $isExpired 
                                        ? '<span class="badge bg-danger bg-opacity-25 border border-danger text-danger p-2" style="font-size:0.85rem;"><i class="fa-solid fa-clock me-1"></i> Đã hết hạn (' . $vc->expiry_date . ')</span>'
                                        : '<span class="badge bg-success bg-opacity-25 border border-success text-success p-2" style="font-size:0.85rem;"><i class="fa-solid fa-calendar-check me-1"></i>' . $vc->expiry_date . '</span>';
                                ?>
                            </td>
                            <td class="text-center">
                                <a href="/webbanhang/index.php?url=admin/voucherDelete/<?php echo $vc->id; ?>" 
                                   class="btn btn-sm btn-outline-danger px-3 rounded-pill" 
                                   onclick="return confirm('Bạn có chắc chắn muốn hủy kích hoạt và xóa mã voucher này?');">
                                    <i class="fa-solid fa-trash-can me-1"></i> Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fa-solid fa-ticket-simple fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0 fs-5">Chưa có mã voucher nào được tạo lập trong hệ thống.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Nạp Footer hệ thống bằng đường dẫn tuyệt đối động an toàn 100%
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>