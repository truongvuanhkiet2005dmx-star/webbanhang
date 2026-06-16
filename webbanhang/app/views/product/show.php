<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a;
        color: #f8fafc;
    }

    .product-show-box {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
    }

    .product-large-img {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .price-glow-premium {
        font-size: 2rem;
        font-weight: 800;
        color: #38bdf8; 
        text-shadow: 0 0 12px rgba(56, 189, 248, 0.3);
    }

    .btn-cart-glow {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        font-weight: 700;
        border: none;
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
        transition: all 0.3s ease;
    }

    .btn-cart-glow:hover {
        background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
        box-shadow: 0 6px 20px rgba(236, 72, 153, 0.5);
        transform: translateY(-1px);
    }

    .badge-category-premium {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        text-transform: uppercase;
        display: inline-block;
        box-shadow: 0 0 10px rgba(139, 92, 246, 0.3);
    }
</style>

<div class="container mt-4 animate__animated animate__fadeIn">
    <div class="card product-show-box border-0 shadow-lg p-4">
        <div class="row g-4 text-start">
            
            <div class="col-md-6">
                <?php 
                $physicalPath = defined('ROOT_PATH') ? ROOT_PATH . $product->image : $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/' . $product->image;
                if (!empty($product->image) && is_file($physicalPath)): 
                ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="product-large-img" alt="Product Image">
                <?php else: ?>
                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-dark text-muted rounded-3" style="min-height: 350px; border: 1px solid rgba(255, 255, 255, 0.05);">
                        <i class="fas fa-cubes fa-3x opacity-25 mb-3"></i>
                        <span class="small text-white-50">Sản phẩm chưa có hình ảnh minh họa</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-6 d-flex flex-column justify-content-between py-2">
                <div>
                    <div class="mb-2">
                        <span class="badge-category-premium">
                            <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars($product->category_name ?? 'Thiết bị', ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                    <h1 class="fw-bold text-white mb-3" style="font-size: 1.85rem; line-height: 1.3;">
                        <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                    </h1>

                    <div class="mb-4">
                        <span class="price-glow-premium"><?php echo number_format($product->price, 0, ',', '.'); ?> đ</span>
                        <span class="text-success small ms-2 fw-semibold"><i class="fas fa-shield-alt me-1"></i> Bảo hành chính hãng 12 tháng</span>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-white-50 text-uppercase small tracking-wider mb-2">Thông số kỹ thuật / Mô tả:</h6>
                        <p class="text-white bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-25 mb-0" style="white-space: pre-line; line-height: 1.6; font-size: 0.9rem;">
                            <?php echo !empty($product->description) ? htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Chưa có thông tin mô tả chi tiết cho dòng sản phẩm này.</em>'; ?>
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 border-top border-secondary border-opacity-50 pt-3 mt-3">
                    <a href="/webbanhang/index.php?url=product/addToCart/<?php echo $product->id; ?>" class="btn btn-cart-glow btn-lg py-2.5 w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-shopping-cart" style="font-size: 1.1rem;"></i> THÊM VÀO GIỎ HÀNG
                    </a>

                    <a href="/webbanhang/index.php?url=product" class="btn btn-outline-light btn-sm py-2">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại cửa hàng
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>