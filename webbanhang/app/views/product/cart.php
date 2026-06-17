<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a;
        color: #f8fafc;
    }
    
    .cart-header-title {
        font-weight: 800;
        background: linear-gradient(45deg, #3b82f6, #8b5cf6, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 1.75rem;
    }

    .cart-table-container {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
    }

    .product-cart-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .price-cyan {
        color: #38bdf8;
        font-weight: 700;
        text-shadow: 0 0 8px rgba(56, 189, 248, 0.2);
    }

    .btn-quantity {
        background: #334155;
        color: #fff;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        font-weight: bold;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-quantity:hover {
        background: #475569;
        color: #38bdf8;
    }

    .btn-checkout-glow {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        color: #ffffff;
        font-weight: 700;
        border: none;
        box-shadow: 0 4px 14px rgba(139, 92, 246, 0.4);
        transition: all 0.3s ease;
    }

    .btn-checkout-glow:hover {
        background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
        box-shadow: 0 6px 20px rgba(236, 72, 153, 0.5);
        transform: translateY(-1px);
        color: #ffffff;
        text-decoration: none;
    }
</style>

<div class="container mt-5 mb-5 animate__animated animate__fadeIn">
    
    <div class="mb-4 text-start">
        <h2 class="cart-header-title mb-1"><i class="fas fa-shopping-basket me-2"></i>Giỏ Hàng Công Nghệ</h2>
        <p class="text-white-50 small">Kiểm tra lại danh sách các thiết bị trước khi tiến hành thanh toán đơn hàng.</p>
    </div>

    <?php if (!empty($cart)): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card cart-table-container border-0 shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-white table-borderless">
                            <thead class="text-white-50 border-bottom border-secondary small text-uppercase">
                                <tr>
                                    <th style="width: 45%;">Sản phẩm</th>
                                    <th class="text-center">Giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-center">Tổng</th>
                                    <th class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalBill = 0;
                                foreach ($cart as $id => $item): 
                                    $subTotal = $item['price'] * $item['quantity'];
                                    $totalBill += $subTotal;
                                ?>
                                    <tr class="border-bottom border-secondary border-opacity-25">
                                        <td class="py-3 text-start">
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                                                    <img src="/webbanhang/<?php echo $item['image']; ?>" class="product-cart-img" alt="Product">
                                                <?php else: ?>
                                                    <div class="product-cart-img d-flex align-items-center justify-content-center bg-secondary text-muted">
                                                        <i class="fas fa-cubes"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-wrap" style="max-width: 200px; color: #f8fafc;"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-center price-cyan">
                                            <?php echo number_format($item['price'], 0, ',', '.'); ?> đ
                                        </td>
                                        
                                        <td class="text-center">
                                            <form action="/webbanhang/index.php?url=product/updateCartQuantity" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                                
                                                <button type="submit" name="action" value="decrease" class="btn-quantity">-</button>
                                                <span class="fw-bold px-1 text-white" style="min-width: 24px;"><?php echo (int)$item['quantity']; ?></span>
                                                <button type="submit" name="action" value="increase" class="btn-quantity">+</button>
                                            </form>
                                        </td>
                                        
                                        <td class="text-center price-cyan fw-bold">
                                            <?php echo number_format($subTotal, 0, ',', '.'); ?> đ
                                        </td>
                                        
                                        <td class="text-center">
                                            <a href="/webbanhang/index.php?url=product/removeFromCart&id=<?php echo $id; ?>" class="text-danger opacity-75 hover-opacity-100" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?');">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card cart-table-container border-0 shadow-sm p-4 text-start">
                    <h5 class="fw-bold text-white mb-3 border-bottom border-secondary pb-2">Tóm tắt đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50 small">Tạm tính:</span>
                        <span class="fw-semibold text-white"><?php echo number_format($totalBill, 0, ',', '.'); ?> đ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-white-50 small">Phí vận chuyển:</span>
                        <span class="text-success small fw-bold">Miễn phí</span>
                    </div>
                    
                    <div class="border-top border-secondary pt-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-white">Tổng thanh toán:</span>
                            <span class="fs-4 fw-bold text-warning" style="text-shadow: 0 0 10px rgba(241, 196, 15, 0.2);"><?php echo number_format($totalBill, 0, ',', '.'); ?> đ</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <a href="/webbanhang/index.php?url=product/checkout" class="btn btn-checkout-glow btn-lg w-100 py-3 small font-weight-bold tracking-wider text-decoration-none text-center">
                            <i class="fas fa-credit-card me-2"></i>Tiến Hành Thanh Toán
                        </a>
                        <a href="/webbanhang/index.php?url=product" class="btn btn-outline-light btn-sm w-100 py-2 mt-2">
                            <i class="fas fa-reply me-1"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card cart-table-container border-0 shadow p-5 text-center my-4">
            <div class="text-muted mb-3 animate__animated animate__bounceIn">
                <i class="fas fa-shopping-cart display-1 opacity-20 text-info"></i>
            </div>
            <h4 class="fw-bold text-white">Giỏ hàng của bạn đang trống</h4>
            <p class="text-white-50 small">Hãy quay lại trang chủ và lựa chọn cho mình những thiết bị công nghệ đỉnh cao nhé.</p>
            <div class="mt-4">
                <a href="/webbanhang/index.php?url=product" class="btn btn-checkout-glow px-5 py-3 rounded-3 text-decoration-none">
                    <i class="fas fa-shopping-bag me-2"></i>Mua sắm ngay
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>