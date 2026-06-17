<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container-fluid my-5 text-white animate__animated animate__fadeIn" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning fw-bold"><i class="fa-solid fa-file-invoice-dollar me-2"></i>QUẢN LÝ ĐƠN HÀNG TOÀN HỆ THỐNG</h2>
        <span class="badge bg-secondary p-2">Mục 2.3 Phân hệ kế toán</span>
    </div>

    <!-- Bảng danh sách đơn hàng cho Admin quản lý -->
    <div class="table-responsive bg-dark border border-secondary rounded-3 p-3" style="background-color: #1e293b !important; border-color: #334155 !important;">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 8%">Mã ĐH</th>
                    <th style="width: 15%">Khách hàng</th>
                    <th style="width: 25%">Địa chỉ giao hàng</th>
                    <th style="width: 15%">Tổng tiền</th>
                    <th style="width: 12%">Thanh toán</th>
                    <th style="width: 12%">Ngày mua</th>
                    <th style="width: 13%" class="text-center">Trạng thái</th>
                    <th style="width: 10%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $od): ?>
                        <tr>
                            <td><strong class="text-info">#<?php echo $od->id; ?></strong></td>
                            <td>
                                <strong class="text-white"><?php echo htmlspecialchars($od->fullname ?? $od->username ?? 'Khách vãng lai', ENT_QUOTES, 'UTF-8'); ?></strong>
                            </td>
                            <td><span class="text-white-50 small"><?php echo htmlspecialchars($od->shipping_address ?? 'Nhận tại cửa hàng', ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="fw-bold text-success fs-6"><?php echo number_format($od->total_amount, 0, ',', '.'); ?> đ</td>
                            <td>
                                <span class="badge bg-secondary text-white-50 small"><?php echo htmlspecialchars($od->payment_method ?? 'COD', ENT_QUOTES, 'UTF-8'); ?></span>
                            </td>
                            <td><small class="text-white-50"><?php echo date('d/m/Y H:i', strtotime($od->created_at)); ?></small></td>
                            <td class="text-center">
                                <?php 
                                    $status = strtolower($od->status ?? 'pending');
                                    if ($status === 'pending') {
                                        echo '<span class="badge bg-warning bg-opacity-15 border border-warning text-warning p-2"><i class="fa-solid fa-clock me-1"></i>Chờ xử lý</span>';
                                    } elseif ($status === 'processing') {
                                        echo '<span class="badge bg-info bg-opacity-15 border border-info text-info p-2"><i class="fa-solid fa-spinner fa-spin me-1"></i>Đang giao</span>';
                                    } elseif ($status === 'completed' || $status === 'delivered') {
                                        echo '<span class="badge bg-success bg-opacity-15 border border-success text-success p-2"><i class="fa-solid fa-circle-check me-1"></i>Đã hoàn thành</span>';
                                    } else {
                                        echo '<span class="badge bg-danger bg-opacity-15 border border-danger text-danger p-2"><i class="fa-solid fa-circle-xmark me-1"></i>Đã hủy</span>';
                                    }
                                ?>
                            </td>
                            <td class="text-center">
                                <a href="/webbanhang/index.php?url=order/adminShow/<?php echo $od->id; ?>" 
                                   class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0 fs-5">Hệ thống chưa ghi nhận bất kỳ đơn hàng nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>