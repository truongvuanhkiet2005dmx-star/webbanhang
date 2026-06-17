<?php include_once dirname(__DIR__) . '/shares/header.php'; ?>

<div class="container my-5 text-white" style="background-color: #0f172a; border-radius: 12px; padding: 30px;">
    <h2 class="text-warning mb-4 border-bottom border-secondary pb-3">
        <i class="fa-solid fa-credit-card me-2"></i>TIẾN HÀNH THANH TOÁN
    </h2>

    <div class="row g-5">
        <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG -->
        <div class="col-md-7">
            <div class="card bg-dark border-secondary p-4 rounded-3 shadow">
                <h4 class="text-info mb-4"><i class="fa-solid fa-truck-fast me-2"></i>Thông tin nhận hàng</h4>
                <form action="/webbanhang/index.php?url=product/processCheckout" method="POST">
                    
                    <!-- 🌟 Ô NHẬP HỌ TÊN ĐÃ ĐƯỢC ÁNH CHIẾU TỰ ĐỘNG -->
                    <div class="mb-3">
                        <label for="name" class="form-label text-white-50">Họ và tên người nhận</label>
                        <input type="text" 
                               class="form-control bg-dark border-secondary text-white" 
                               id="name" 
                               name="name" 
                               required 
                               placeholder="Ví dụ: Nguyễn Văn A"
                               value="<?php echo htmlspecialchars($user->fullname ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <!-- 🌟 Ô NHẬP SỐ ĐIỆN THOẠI ĐÃ ĐƯỢC ÁNH CHIẾU TỰ ĐỘNG -->
                    <div class="mb-3">
                        <label for="phone" class="form-label text-white-50">Số điện thoại</label>
                        <input type="tel" 
                               class="form-control bg-dark border-secondary text-white" 
                               id="phone" 
                               name="phone" 
                               required 
                               placeholder="Ví dụ: 0987654321"
                               value="<?php echo htmlspecialchars($user->phone ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <!-- 🌟 Ô NHẬP ĐỊA CHỈ ĐÃ ĐƯỢC ÁNH CHIẾU TỰ ĐỘNG -->
                    <div class="mb-4">
                        <label for="address" class="form-label text-white-50">Địa chỉ giao hàng chi tiết</label>
                        <textarea class="form-control bg-dark border-secondary text-white" 
                                  id="address" 
                                  name="address" 
                                  rows="3" 
                                  required 
                                  placeholder="Số nhà, tên đường, phường/xã, quận/huyện..."><?php echo htmlspecialchars($user->address ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold shadow py-3">
                        <i class="fa-solid fa-circle-check me-2"></i>XÁC NHẬN ĐẶT HÀNG
                    </button>
                </form>
            </div>
        </div>

        <!-- CỘT PHẢI: GIỎ HÀNG & ÁP DỤNG VOUCHER -->
        <div class="col-md-5">
            <!-- Tóm tắt đơn hàng -->
            <div class="card bg-dark border-secondary p-4 rounded-3 shadow mb-4">
                <h4 class="text-info mb-4"><i class="fa-solid fa-basket-shopping me-2"></i>Đơn hàng của bạn</h4>
                <div class="mb-4">
                    <?php 
                        $total = 0;
                        if (!empty($_SESSION['cart'])): 
                            foreach ($_SESSION['cart'] as $id => $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                    ?>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <small class="text-muted">Số lượng: <?php echo $item['quantity']; ?></small>
                                    </div>
                                    <span class="text-success fw-bold"><?php echo number_format($subtotal, 0, ',', '.'); ?> đ</span>
                                </div>
                    <?php 
                            endforeach;
                        else:
                    ?>
                            <p class="text-muted text-center py-3">Giỏ hàng trống rỗng.</p>
                    <?php endif; ?>
                </div>

                <!-- PHÂN HỆ VOUCHER (MỤC 2.4 BÁO CÁO MẪU) -->
                <div class="border-top border-secondary pt-3 mb-4">
                    <h6 class="text-warning mb-2"><i class="fa-solid fa-ticket me-2"></i>Áp dụng mã giảm giá</h6>
                    <form action="/webbanhang/index.php?url=voucher/apply" method="POST" class="d-flex gap-2 mb-2">
                        <input type="text" name="voucher_code" class="form-control form-control-sm bg-dark border-secondary text-white font-monospace" placeholder="Nhập mã giảm giá..." required>
                        <button type="submit" class="btn btn-sm btn-info text-dark fw-bold px-3">Áp dụng</button>
                    </form>

                    <!-- Thông báo trạng thái voucher -->
                    <?php if (isset($_SESSION['voucher_success'])): ?>
                        <div class="alert alert-success bg-success bg-opacity-15 border-success text-success p-2 mb-0" style="font-size: 0.85rem;">
                            <i class="fa-solid fa-circle-check me-1"></i> <?php echo $_SESSION['voucher_success']; unset($_SESSION['voucher_success']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['voucher_error'])): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-2 mb-0" style="font-size: 0.85rem;">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> <?php echo $_SESSION['voucher_error']; unset($_SESSION['voucher_error']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tính toán tổng hóa đơn sau khi áp dụng Voucher -->
                <div class="border-top border-secondary pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Tạm tính:</span>
                        <span class="fw-semibold"><?php echo number_format($total, 0, ',', '.'); ?> đ</span>
                    </div>

                    <?php 
                        $discount = 0;
                        if (isset($_SESSION['applied_voucher'])): 
                            $discountPercent = $_SESSION['applied_voucher']['discount'];
                            $discount = ($total * $discountPercent) / 100;
                            $total = $total - $discount;
                    ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Giảm giá (<?php echo $discountPercent; ?>%):</span>
                                <span>- <?php echo number_format($discount, 0, ',', '.'); ?> đ</span>
                            </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary">
                        <span class="fs-5 fw-bold text-warning">Tổng thanh toán:</span>
                        <span class="fs-4 fw-bold text-success"><?php echo number_format($total, 0, ',', '.'); ?> đ</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once dirname(__DIR__) . '/shares/footer.php'; ?>