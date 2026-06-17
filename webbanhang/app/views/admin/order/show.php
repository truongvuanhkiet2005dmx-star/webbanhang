<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container my-5 text-white animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning fw-bold"><i class="fa-solid fa-circle-info me-2"></i>CHI TIẾT ĐƠN HÀNG #<?php echo $order->id; ?></h2>
        <a href="/webbanhang/index.php?url=order/adminList" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    <div class="row g-4">
        <!-- 1. THÔNG TIN KHÁCH HÀNG & THAO TÁC CẬP NHẬT TRẠNG THÁI -->
        <div class="col-lg-4">
            <div class="card p-4 mb-4 shadow" style="background-color: #1e293b; border: 1px solid #334155; border-radius: 12px;">
                <h5 class="text-warning fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="fa-solid fa-user me-2"></i>THÔNG TIN GIAO HÀNG
                </h5>
                <p class="mb-2"><strong class="text-white-50">Khách hàng:</strong> <?php echo htmlspecialchars($order->fullname ?? $order->username ?? 'Khách vãng lai', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-2"><strong class="text-white-50">Email đăng ký:</strong> <?php echo htmlspecialchars($order->email ?? '---', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-2"><strong class="text-white-50">Số điện thoại:</strong> <?php echo htmlspecialchars($order->phone ?? '---', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-2"><strong class="text-white-50">Địa chỉ giao:</strong> <span class="text-info"><?php echo htmlspecialchars($order->shipping_address ?? 'Nhận tại shop', ENT_QUOTES, 'UTF-8'); ?></span></p>
                <p class="mb-2"><strong class="text-white-50">Phương thức:</strong> <?php echo htmlspecialchars($order->payment_method ?? 'COD', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-0"><strong class="text-white-50">Thời gian mua:</strong> <?php echo date('d/m/Y H:i:s', strtotime($order->created_at)); ?></p>
            </div>

            <!-- Khối cập nhật trạng thái đơn hàng -->
            <div class="card p-4 shadow" style="background-color: #1e293b; border: 1px solid #334155; border-radius: 12px;">
                <h5 class="text-warning fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="fa-solid fa-arrows-spin me-2"></i>TRẠNG THÁI ĐƠN HÀNG
                </h5>
                
                <form action="/webbanhang/index.php?url=order/updateStatus" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                    
                    <div class="mb-4">
                        <label for="status" class="form-label text-white-50 small">Cập nhật tiến trình:</label>
                        <select name="status" id="status" class="form-select bg-dark text-white border-secondary">
                            <option value="Pending" <?php echo (strtolower($order->status) === 'pending') ? 'selected' : ''; ?>>Chờ xử lý (Pending)</option>
                            <option value="Processing" <?php echo (strtolower($order->status) === 'processing') ? 'selected' : ''; ?>>Đang vận chuyển (Processing)</option>
                            <option value="Completed" <?php echo (strtolower($order->status) === 'completed' || strtolower($order->status) === 'delivered') ? 'selected' : ''; ?>>Đã hoàn thành (Completed)</option>
                            <option value="Cancelled" <?php echo (strtolower($order->status) === 'cancelled') ? 'selected' : ''; ?>>Hủy bỏ hóa đơn (Cancelled)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100 fw-bold rounded-pill text-dark shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> CẬP NHẬT TRẠNG THÁI
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. DANH SÁCH CHI TIẾT SẢN PHẨM TRONG ĐƠN -->
        <div class="col-lg-8">
            <div class="card p-4 shadow" style="background-color: #1e293b; border: 1px solid #334155; border-radius: 12px;">
                <h5 class="text-warning fw-bold mb-4 border-bottom border-secondary pb-2">
                    <i class="fa-solid fa-box-open me-2"></i>DANH SÁCH SẢN PHẨM ĐÃ MUA
                </h5>

                <div class="table-responsive">
                    <table class="table table-dark table-borderless align-middle mb-0">
                        <thead>
                            <tr class="border-bottom border-secondary text-white-50 small">
                                <th>Ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orderDetails)): ?>
                                <?php foreach ($orderDetails as $item): ?>
                                    <tr class="border-bottom border-secondary border-opacity-10">
                                        <td>
                                            <?php if (!empty($item->image)): ?>
                                                <img src="/webbanhang/<?php echo htmlspecialchars($item->image, ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail bg-dark border-secondary rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="badge bg-dark text-muted"><i class="fa-solid fa-image"></i></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong class="text-info"><?php echo htmlspecialchars($item->product_name ?? 'Sản phẩm công nghệ', ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                        <td class="text-center fw-bold text-white"><?php echo $item->quantity; ?></td>
                                        <td class="text-end text-white-50"><?php echo number_format($item->price, 0, ',', '.'); ?> đ</td>
                                        <td class="text-end fw-bold text-success"><?php echo number_format($item->price * $item->quantity, 0, ',', '.'); ?> đ</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Không tìm thấy chi tiết sản phẩm nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 border-top border-secondary border-opacity-25 pt-4">
                    <h5 class="mb-0 fw-bold text-white">TỔNG GIÁ TRỊ HÓA ĐƠN:</h5>
                    <h3 class="mb-0 fw-bold text-success"><?php echo number_format($order->total_amount, 0, ',', '.'); ?> VNĐ</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>