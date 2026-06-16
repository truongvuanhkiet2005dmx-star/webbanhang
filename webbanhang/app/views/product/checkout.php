<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a;
        color: #f8fafc;
    }
    
    .checkout-title {
        font-weight: 800;
        background: linear-gradient(45deg, #00f2fe, #4facfe);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 1.75rem;
    }

    .checkout-box {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
    }

    .price-cyan {
        color: #38bdf8;
        font-weight: 700;
        text-shadow: 0 0 8px rgba(56, 189, 248, 0.2);
    }

    .btn-order-glow {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        color: #ffffff;
        font-weight: 700;
        border: none;
        box-shadow: 0 4px 14px rgba(46, 204, 113, 0.4);
        transition: all 0.3s ease;
    }

    .btn-order-glow:hover {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        box-shadow: 0 6px 20px rgba(46, 204, 113, 0.6);
        transform: translateY(-1px);
    }

    .checkout-item-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>

<div class="container mt-4 animate__animated animate__fadeIn">

    <div class="mb-4">
        <h2 class="checkout-title mb-1"><i class="fas fa-credit-card me-2"></i>Thanh Toán Đơn Hàng</h2>
        <p class="text-muted small">Vui lòng hoàn tất thông tin giao hàng bên dưới để chúng tôi xử lý đơn hàng công nghệ của bạn.</p>
    </div>

    <?php 
    $cart = $_SESSION['cart'] ?? []; 
    if (!empty($cart)): 
    ?>
        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="card checkout-box border-0 shadow-sm p-4 text-start">
                    <h5 class="fw-bold text-white mb-4 border-bottom border-secondary pb-2">
                        <i class="fas fa-truck text-warning me-2"></i>Thông tin nhận hàng
                    </h5>
                    
                    <form method="POST" action="/webbanhang/index.php?url=product/processCheckout">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label text-white-50 small fw-semibold">Họ và tên người nhận:</label>
                            <input type="text" id="name" name="name" class="form-control form-control-lg bg-secondary text-white border-0" 
                                   placeholder="Nhập tên người nhận hàng" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label text-white-50 small fw-semibold">Số điện thoại:</label>
                            <input type="tel" id="phone" name="phone" class="form-control form-control-lg bg-secondary text-white border-0" 
                                   placeholder="Nhập số điện thoại liên hệ" required>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label text-white-50 small fw-semibold">Địa chỉ giao hàng:</label>
                            <textarea id="address" name="address" class="form-control bg-secondary text-white border-0" rows="3" 
                                      placeholder="Ghi rõ số nhà, tên đường, phường/xã, quận/huyện..." required></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-order-glow btn-lg w-100 py-3 small uppercase tracking-wider">
                                <i class="fas fa-check-circle me-2"></i>XÁC NHẬN ĐẶT HÀNG
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card checkout-box border-0 shadow-sm p-4 text-start">
                    <h5 class="fw-bold text-white mb-3 border-bottom border-secondary pb-2">
                        <i class="fas fa-shopping-bag text-warning me-2"></i>Đơn hàng gồm có
                    </h5>

                    <div class="pe-1" style="max-height: 240px; overflow-y: auto;">
                        <?php 
                        $totalBill = 0;
                        foreach ($cart as $id => $item): 
                            $subTotal = $item['price'] * $item['quantity'];
                            $totalBill += $subTotal;
                        ?>
                            <div class="d-flex align-items-center justify-content-between border-bottom border-secondary border-opacity-25 py-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                                        <img src="/webbanhang/<?php echo $item['image']; ?>" class="checkout-item-img" alt="Product">
                                    <?php else: ?>
                                        <div class="checkout-item-img d-flex align-items-center justify-content-center bg-secondary text-muted">
                                            <i class="fas fa-cubes"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <span class="d-block text-white fw-semibold text-truncate small" style="max-width: 160px;"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <span class="text-white-50 small" style="font-size: 0.75rem;">Số lượng: <?php echo $item['quantity']; ?></span>
                                    </div>
                                </div>
                                <span class="price-cyan small"><?php echo number_format($subTotal, 0, ',', '.'); ?> đ</span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4 pt-2 border-top border-secondary">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-white-50 small">Tổng tiền hàng:</span>
                            <span class="fw-semibold text-white small"><?php echo number_format($totalBill, 0, ',', '.'); ?> đ</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-white-50 small">Phí giao hàng:</span>
                            <span class="text-success small fw-bold">Miễn phí</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top border-secondary pt-3">
                            <span class="fw-bold text-white">Tổng cần trả:</span>
                            <span class="fs-4 fw-800 text-warning" style="text-shadow: 0 0 10px rgba(241, 196, 15, 0.2);"><?php echo number_format($totalBill, 0, ',', '.'); ?> đ</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="/webbanhang/index.php?url=product/cart" class="btn btn-outline-light btn-sm w-100 py-2">
                            <i class="fas fa-chevron-left me-1"></i> Quay lại sửa giỏ hàng
                        </a>
                    </div>
                </div>
            </div>

        </div>
    <?php else: ?>
        <div class="card checkout-box border-0 shadow p-5 text-center my-4">
            <div class="text-muted mb-3">
                <i class="fas fa-exclamation-circle display-1 opacity-20 text-danger"></i>
            </div>
            <h4 class="fw-bold text-white">Không có sản phẩm nào để thanh toán</h4>
            <p class="text-white-50 small">Hệ thống ghi nhận giỏ hàng của bạn đang rỗng, vui lòng quay lại trang chủ.</p>
            <div class="mt-4">
                <a href="/webbanhang/index.php?url=product" class="btn btn-primary px-5 py-2 rounded-3 text-decoration-none" style="background: linear-gradient(135deg, #3b82f6, #8b5cf6); border: none;">
                    Quay về mua hàng
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>