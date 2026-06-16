<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a; 
        color: #f8fafc;
    }
    
    /* Thiết kế khối header tối màu đồng bộ với module category */
    .product-header-box {
        background: #1e293b !important;
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .section-title {
        font-weight: 800;
        letter-spacing: -0.5px;
        background: linear-gradient(45deg, #3b82f6, #8b5cf6, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 1.75rem;
    }

    /* Hệ thống Bento Grid */
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        grid-auto-flow: dense;
        gap: 20px;
    }

    .bento-card-wrapper {
        position: relative;
        padding: 2px; 
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.05));
        overflow: hidden;
        height: 100%;
        transition: background 0.4s ease;
    }

    .bento-card-wrapper:hover {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
    }

    .bento-card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: all 0.4s ease;
    }

    .bento-card-wrapper:hover .bento-card {
        background: rgba(15, 23, 42, 0.85);
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.2);
    }

    .bento-row-layout {
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
    }

    @media (min-width: 768px) {
        .bento-grid .bento-item-featured {
            grid-column: span 2;
        }
        .bento-item-featured .bento-row-layout {
            flex-direction: row;
        }
        .bento-item-featured .card-img-wrapper {
            width: 45%;
            height: auto;
            min-height: 100%;
        }
        .bento-item-featured .card-body {
            width: 55%;
        }
    }

    .card-img-wrapper {
        position: relative;
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #1e293b;
        display: block;
    }

    .card-img-wrapper::after {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 100%);
        transform: skewX(-25deg);
        transition: none;
    }

    .bento-card:hover .card-img-wrapper::after {
        left: 150%;
        transition: all 0.7s ease-in-out;
    }

    .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1), filter 0.3s ease;
        filter: brightness(0.9);
    }

    .bento-card:hover .card-img-wrapper img {
        transform: scale(1.05);
        filter: brightness(1.05);
    }

    .category-badge-neon {
        position: absolute;
        top: 10px; right: 10px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #ffffff;
        font-size: 0.6rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 8px;
        text-transform: uppercase;
        z-index: 2;
        box-shadow: 0 0 10px rgba(139, 92, 246, 0.4);
    }

    .product-title-premium {
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.3;
    }
    
    .product-title-premium a {
        color: #f8fafc;
        transition: color 0.2s;
    }
    .bento-card:hover .product-title-premium a {
        color: #3b82f6;
    }

    .product-desc {
        font-size: 0.8rem;
        color: #94a3b8;
        line-height: 1.4;
    }

    .product-price-premium {
        font-size: 1.25rem;
        font-weight: 800;
        color: #38bdf8; 
        text-shadow: 0 0 8px rgba(56, 189, 248, 0.3);
    }

    .btn-buy-minimal {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 9px 12px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-buy-minimal:hover {
        background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
        box-shadow: 0 0 15px rgba(236, 72, 153, 0.4);
        transform: translateY(-1px);
    }

    /* Nút thêm mới phát sáng ngọc lục bảo không lo bị mờ */
    .btn-emerald-glow {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        color: #ffffff !important;
        font-weight: 700;
        border: none !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-emerald-glow:hover {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6) !important;
        transform: translateY(-2px);
    }

    /* Thanh chứa nút hành động Admin phong cách Bento */
    .admin-bento-actions {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        margin-top: 10px;
        padding-top: 8px;
        display: flex;
        gap: 6px;
    }

    .btn-bento-admin {
        flex: 1;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 6px;
        border-radius: 8px;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .btn-bento-admin.view {
        background: rgba(56, 189, 248, 0.08); color: #38bdf8;
    }
    .btn-bento-admin.view:hover {
        background: rgba(56, 189, 248, 0.2); color: #0ea5e9; border-color: rgba(56, 189, 248, 0.3);
    }
    .btn-bento-admin.edit {
        background: rgba(245, 158, 11, 0.08); color: #f59e0b;
    }
    .btn-bento-admin.edit:hover {
        background: rgba(245, 158, 11, 0.2); color: #d97706; border-color: rgba(245, 158, 11, 0.3);
    }
    .btn-bento-admin.delete {
        background: rgba(239, 68, 68, 0.05); color: #fca5a5;
    }
    .btn-bento-admin.delete:hover {
        background: rgba(239, 68, 68, 0.2); color: #f87171; border-color: rgba(239, 68, 68, 0.3);
    }
</style>

<div class="container mt-4 animate__animated animate__fadeIn">

    <div class="d-flex justify-content-between align-items-center product-header-box gap-3 shadow-sm">
        <div>
            <h2 class="section-title mb-0">Dòng Chảy Công Nghệ</h2>
            <p class="text-white-50 small mb-0" style="font-size: 0.8rem;">Hệ thống phân phối thiết thiết bị điện tử chính hãng cao cấp.</p>
        </div>
        
        <a href="/webbanhang/index.php?url=product/add" class="btn btn-emerald-glow fw-bold px-4 py-2.5 rounded-3 d-flex align-items-center gap-2">
            <i class="fas fa-plus-circle" style="font-size: 1rem;"></i> Thêm sản phẩm mới
        </a>
    </div>

    <?php if (!empty($products)): ?>
        <div class="bento-grid">
            <?php 
            $index = 0;
            foreach ($products as $product): 
                $index++;
                $isFeatured = ($index === 1) ? 'bento-item-featured' : '';
            ?>
                <div class="<?php echo $isFeatured; ?>">
                    <div class="bento-card-wrapper shadow-sm">
                        <div class="card bento-card border-0">
                            <div class="bento-row-layout">
                                
                                <span class="category-badge-neon">
                                    <?php echo htmlspecialchars($product->category_name ?? 'Gadget', ENT_QUOTES, 'UTF-8'); ?>
                                </span>

                                <a href="/webbanhang/index.php?url=product/show/<?php echo $product->id; ?>" class="card-img-wrapper">
                                    <?php 
                                    $physicalPath = defined('ROOT_PATH') ? ROOT_PATH . $product->image : $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/' . $product->image;
                                    if (!empty($product->image) && is_file($physicalPath)): 
                                    ?>
                                        <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" alt="Product Image">
                                    <?php else: ?>
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-muted">
                                            <i class="fas fa-cubes fa-lg opacity-30"></i>
                                        </div>
                                    <?php endif; ?>
                                </a>

                                <div class="card-body d-flex flex-column p-3">
                                    <h3 class="product-title-premium mb-1">
                                        <a href="/webbanhang/index.php?url=product/show/<?php echo $product->id; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </h3>
                                    
                                    <p class="product-desc mb-2 text-truncate">
                                        <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <div class="mb-2">
                                            <span class="product-price-premium"><?php echo number_format($product->price, 0, ',', '.'); ?> đ</span>
                                        </div>

                                        <a href="/webbanhang/index.php?url=product/addToCart/<?php echo $product->id; ?>" class="btn btn-buy-minimal w-100 d-flex align-items-center justify-content-center mb-2">
                                            <i class="fas fa-shopping-cart me-1" style="font-size: 0.75rem;"></i> Thêm Vào Giỏ
                                        </a>

                                        <div class="admin-bento-actions">
                                            <a href="/webbanhang/index.php?url=product/show/<?php echo $product->id; ?>" class="btn-bento-admin view">
                                                <i class="fas fa-eye"></i> Xem
                                            </a>
                                            <a href="/webbanhang/index.php?url=product/edit/<?php echo $product->id; ?>" class="btn-bento-admin edit">
                                                <i class="fas fa-sliders-h"></i> Sửa
                                            </a>
                                            <a href="/webbanhang/index.php?url=product/delete/<?php echo $product->id; ?>" class="btn-bento-admin delete" onclick="return confirm('Xóa sản phẩm công nghệ này?');">
                                                <i class="fas fa-trash-alt"></i> Xóa
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-dark text-center py-5 rounded-3 border-secondary shadow-sm" role="alert" style="background: #1e293b;">
            <i class="fas fa-box-open display-4 text-muted mb-3 opacity-30"></i>
            <p class="mb-0 text-secondary fw-semibold">Kho sản phẩm trống rỗng hoặc chưa nạp cơ sở dữ liệu.</p>
        </div>
    <?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>