<?php include_once dirname(__DIR__) . '/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a; 
        color: #f8fafc;
    }
    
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

    .search-filter-container {
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .api-search-input {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 30px !important;
        padding: 12px 20px !important;
        transition: all 0.3s ease;
    }

    .api-search-input:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 15px rgba(255, 193, 7, 0.3) !important;
    }

    .btn-filter-category {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid #334155;
        color: #94a3b8;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .btn-filter-category:hover, .btn-filter-category.active {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #0f172a;
        font-weight: 700;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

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
        color: #ffc107;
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
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        box-shadow: 0 0 15px rgba(255, 193, 7, 0.4);
        transform: translateY(-1px);
        color: #0f172a;
        text-decoration: none;
    }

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
        color: #ffffff !important;
        text-decoration: none;
    }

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
        text-decoration: none;
    }
    .btn-bento-admin.edit {
        background: rgba(245, 158, 11, 0.08); color: #f59e0b;
    }
    .btn-bento-admin.edit:hover {
        background: rgba(245, 158, 11, 0.2); color: #d97706; border-color: rgba(245, 158, 11, 0.3);
        text-decoration: none;
    }
    .btn-bento-admin.delete {
        background: rgba(239, 68, 68, 0.05); color: #fca5a5;
    }
    .btn-bento-admin.delete:hover {
        background: rgba(239, 68, 68, 0.2); color: #f87171; border-color: rgba(239, 68, 68, 0.3);
        text-decoration: none;
    }

    .skeleton-box {
        background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
        background-size: 200% 100%;
        animation: loading-shimmer 1.5s infinite;
        border-radius: 8px;
    }

    @keyframes loading-shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<div class="container mt-4 mb-5 animate__animated animate__fadeIn">

    <!-- Header phần đầu trang -->
    <div class="d-flex justify-content-between align-items-center product-header-box gap-3 shadow-sm">
        <div class="text-start">
            <h2 class="section-title mb-0">Dòng Chảy Công Nghệ</h2>
            <p class="text-white-50 small mb-0" style="font-size: 0.8rem;">Hệ thống phân phối thiết bị giày chính hãng cao cấp (Live API).</p>
        </div>
        
        <?php if (isset($_SESSION['role']) && (int)$_SESSION['role'] === 1): ?>
            <a href="/webbanhang/index.php?url=product/add" class="btn btn-emerald-glow fw-bold px-4 py-2.5 rounded-3 d-flex align-items-center gap-2">
                <i class="fas fa-plus-circle" style="font-size: 1rem;"></i> Thêm sản phẩm mới
            </a>
        <?php endif; ?>
    </div>

    <!-- KHỐI TÌM KIẾM VÀ BỘ LỌC DANH MỤC QUA API -->
    <div class="search-filter-container shadow-sm text-start">
        <div class="row g-3 align-items-center mb-3">
            <div class="col-md-6">
                <label class="form-label text-white-50 small fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> TÌM KIẾM SẢN PHẨM KHÔNG CẦN REFRESH</label>
                <input type="text" id="apiSearchInput" class="form-control api-search-input" placeholder="Gõ tên hoặc mô tả để tìm kiếm nhanh...">
            </div>
            <div class="col-md-6 text-md-end text-start">
                <span class="badge bg-dark border border-secondary text-info p-2" id="productCountBadge">Đang khởi tạo bộ lọc...</span>
            </div>
        </div>

        <div class="border-top border-secondary border-opacity-10 pt-3">
            <label class="form-label text-white-50 small fw-bold mb-2"><i class="fa-solid fa-tags me-1"></i> LỌC THEO DANH MỤC (API CATEGORY):</label>
            <div class="d-flex flex-wrap gap-2" id="categoryTabsContainer">
                <button class="btn btn-filter-category active" data-category-id="all">Tất cả sản phẩm</button>
            </div>
        </div>
    </div>

    <!-- KHU VỰC HIỂN THỊ SẢN PHẨM -->
    <div id="productsDisplayContainer">
        
        <!-- 1. GIAO DIỆN PHP TĨNH (Tải tức thì, tránh trống màn hình khi vào web) -->
        <?php if (!empty($products)): ?>
            <div class="bento-grid" id="phpProductsGrid">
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
                                        <?php echo htmlspecialchars($product->category_name ?? 'Sneaker', ENT_QUOTES, 'UTF-8'); ?>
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

                                    <div class="card-body d-flex flex-column p-3 text-start">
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

                                            <?php if (isset($_SESSION['role']) && (int)$_SESSION['role'] === 1): ?>
                                                <div class="admin-bento-actions">
                                                    <a href="/webbanhang/index.php?url=product/show/<?php echo $product->id; ?>" class="btn-bento-admin view">
                                                        <i class="fas fa-eye"></i> Xem
                                                    </a>
                                                    <a href="/webbanhang/index.php?url=product/edit/<?php echo $product->id; ?>" class="btn-bento-admin edit">
                                                        <i class="fas fa-sliders-h"></i> Sửa
                                                    </a>
                                                    <a href="/webbanhang/index.php?url=product/delete/<?php echo $product->id; ?>" class="btn-bento-admin delete">
                                                        <i class="fas fa-trash-alt"></i> Xóa
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-dark text-center py-5 rounded-3 border-secondary shadow-sm" id="phpProductsEmptyAlert" role="alert" style="background: #1e293b;">
                <i class="fas fa-box-open display-4 text-muted mb-3 opacity-30"></i>
                <p class="mb-0 text-secondary fw-semibold">Kho sản phẩm trống rỗng hoặc chưa nạp cơ sở dữ liệu.</p>
            </div>
        <?php endif; ?>

        <!-- 2. GIAO DIỆN SKELETON (Chờ kết nối AJAX) -->
        <div class="bento-grid d-none" id="loadingSkeleton">
            <?php for ($i = 0; $i < 8; $i++): ?>
                <div class="bento-card-wrapper" style="height: 380px;">
                    <div class="bento-card p-3">
                        <div class="skeleton-box w-100 mb-3" style="height: 180px;"></div>
                        <div class="skeleton-box w-75 mb-2" style="height: 20px;"></div>
                        <div class="skeleton-box w-50 mb-3" style="height: 15px;"></div>
                        <div class="skeleton-box w-100 mt-auto" style="height: 40px; border-radius: 10px;"></div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <!-- 3. GIAO DIỆN KẾT QUẢ DỰA TRÊN JS API (Hiển thị khi tìm kiếm/lọc hoạt động) -->
        <div class="bento-grid d-none" id="realProductsGrid">
            <!-- Render kết quả qua JavaScript -->
        </div>

        <!-- Trạng thái không tìm thấy kết quả -->
        <div class="alert alert-dark text-center py-5 d-none rounded-3 border-secondary shadow-sm" id="emptyResultAlert" style="background: #1e293b;">
            <i class="fas fa-box-open display-4 text-muted mb-3 opacity-30"></i>
            <p class="mb-0 text-secondary fw-semibold">Không tìm thấy sản phẩm nào khớp với bộ lọc hoặc từ khóa của bạn.</p>
        </div>
    </div>

</div>

<!-- 🌟 CUSTOM CONFIRMATION MODAL CHO KHÁCH HÀNG (TRÁNH DÙNG confirm()) -->
<div class="modal fade" id="clientConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary text-white shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-warning fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Xác nhận hành động</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start py-4">
                <p id="clientConfirmMessage" class="mb-0 fs-6 text-white-50">Bạn có chắc muốn thực hiện thao tác này?</p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="button" id="clientConfirmBtn" class="btn btn-warning rounded-pill px-4 text-dark fw-bold">Xác nhận</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const PRODUCT_API_URL = "/webbanhang/index.php?url=productApi/index";
    const CATEGORY_API_URL = "/webbanhang/index.php?url=categoryApi/index";

    let localProducts = [];
    let localCategories = [];
    
    let currentSearchQuery = "";
    let currentSelectedCategory = "all";

    const apiSearchInput = document.getElementById("apiSearchInput");
    const categoryTabsContainer = document.getElementById("categoryTabsContainer");
    const phpProductsGrid = document.getElementById("phpProductsGrid");
    const phpProductsEmptyAlert = document.getElementById("phpProductsEmptyAlert");
    const loadingSkeleton = document.getElementById("loadingSkeleton");
    const realProductsGrid = document.getElementById("realProductsGrid");
    const emptyResultAlert = document.getElementById("emptyResultAlert");
    const productCountBadge = document.getElementById("productCountBadge");

    const isAdmin = <?php echo (isset($_SESSION['role']) && (int)$_SESSION['role'] === 1) ? 'true' : 'false'; ?>;

    // Custom Confirmation Helper
    function askClientConfirm(message, onConfirm) {
        document.getElementById('clientConfirmMessage').innerText = message;
        const confirmBtn = document.getElementById('clientConfirmBtn');
        
        const newConfirmBtn = confirmBtn.cloneNode(true);
        confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

        newConfirmBtn.addEventListener('click', function() {
            const modalEl = document.getElementById('clientConfirmModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            onConfirm();
        });

        const myModal = new bootstrap.Modal(document.getElementById('clientConfirmModal'));
        myModal.show();
    }

    async function initApp() {
        try {
            updateCountBadgeFromPHP();

            const [productsRes, categoriesRes] = await Promise.all([
                fetch(PRODUCT_API_URL),
                fetch(CATEGORY_API_URL)
            ]);

            if (productsRes.ok) {
                localProducts = await productsRes.json();
            }
            if (categoriesRes.ok) {
                localCategories = await categoriesRes.json();
            }

            renderCategoryTabs();
            
            if (localProducts.length > 0) {
                productCountBadge.innerText = `Sẵn sàng tìm kiếm (${localProducts.length} sản phẩm)`;
            }

        } catch (error) {
            console.error("Lỗi tải API bổ trợ: ", error);
            productCountBadge.innerText = "Chế độ Offline";
            productCountBadge.className = "badge bg-secondary p-2";
        }
    }

    function updateCountBadgeFromPHP() {
        if (phpProductsGrid) {
            const count = phpProductsGrid.querySelectorAll('.bento-card-wrapper').length;
            productCountBadge.innerText = `Tổng số: ${count} sản phẩm`;
        } else {
            productCountBadge.innerText = "Danh sách trống";
        }
    }

    function renderCategoryTabs() {
        localCategories.forEach(cat => {
            const btn = document.createElement("button");
            btn.className = "btn btn-filter-category";
            btn.setAttribute("data-category-id", cat.id);
            btn.innerText = cat.name;

            btn.addEventListener("click", function() {
                document.querySelectorAll(".btn-filter-category").forEach(b => b.classList.remove("active"));
                btn.classList.add("active");

                currentSelectedCategory = cat.id;
                filterAndRenderProducts();
            });

            categoryTabsContainer.appendChild(btn);
        });

        const btnAll = categoryTabsContainer.querySelector('[data-category-id="all"]');
        if (btnAll) {
            btnAll.addEventListener("click", function() {
                document.querySelectorAll(".btn-filter-category").forEach(b => b.classList.remove("active"));
                btnAll.classList.add("active");
                currentSelectedCategory = "all";
                filterAndRenderProducts();
            });
        }
    }

    function filterAndRenderProducts() {
        const isDefaultState = (currentSearchQuery.trim() === "" && currentSelectedCategory === "all");

        if (isDefaultState) {
            if (phpProductsGrid) phpProductsGrid.classList.remove("d-none");
            if (phpProductsEmptyAlert) phpProductsEmptyAlert.classList.remove("d-none");
            
            realProductsGrid.classList.add("d-none");
            emptyResultAlert.classList.add("d-none");
            loadingSkeleton.classList.add("d-none");
            
            updateCountBadgeFromPHP();
            return;
        }

        if (phpProductsGrid) phpProductsGrid.classList.add("d-none");
        if (phpProductsEmptyAlert) phpProductsEmptyAlert.classList.add("d-none");

        let filtered = localProducts.filter(prod => {
            const matchCategory = (currentSelectedCategory === "all") || 
                                  (prod.category_id && parseInt(prod.category_id) === parseInt(currentSelectedCategory)) ||
                                  (prod.category_name && prod.category_name.toLowerCase() === getCategoryNameById(currentSelectedCategory).toLowerCase());

            const keyword = currentSearchQuery.toLowerCase().trim();
            const matchSearch = !keyword || 
                                (prod.name && prod.name.toLowerCase().includes(keyword)) ||
                                (prod.description && prod.description.toLowerCase().includes(keyword));

            return matchCategory && matchSearch;
        });

        productCountBadge.innerText = `Tìm thấy: ${filtered.length} kết quả`;

        if (filtered.length > 0) {
            emptyResultAlert.classList.add("d-none");
            realProductsGrid.classList.remove("d-none");
            
            let html = "";
            filtered.forEach((prod, idx) => {
                const isFeatured = (idx === 0) ? "bento-item-featured" : "";
                const categoryName = prod.category_name || "Gadget";
                const prodPrice = parseFloat(prod.price).toLocaleString('vi-VN');

                html += `
                <div class="${isFeatured}">
                    <div class="bento-card-wrapper shadow-sm">
                        <div class="card bento-card border-0">
                            <div class="bento-row-layout">
                                
                                <span class="category-badge-neon">${categoryName}</span>

                                <a href="/webbanhang/index.php?url=product/show/${prod.id}" class="card-img-wrapper">
                                    ${prod.image ? 
                                        `<img src="/webbanhang/${prod.image}" alt="${prod.name}">` : 
                                        `<div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-muted"><i class="fas fa-cubes fa-lg opacity-30"></i></div>`
                                    }
                                </a>

                                <div class="card-body d-flex flex-column p-3 text-start">
                                    <h3 class="product-title-premium mb-1">
                                        <a href="/webbanhang/index.php?url=product/show/${prod.id}" class="text-decoration-none">
                                            ${prod.name}
                                        </a>
                                    </h3>
                                    
                                    <p class="product-desc mb-2 text-truncate">
                                        ${prod.description || 'Chưa có mô tả chi tiết cho sản phẩm.'}
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <div class="mb-2">
                                            <span class="product-price-premium">${prodPrice} đ</span>
                                        </div>

                                        <a href="/webbanhang/index.php?url=product/addToCart/${prod.id}" class="btn btn-buy-minimal w-100 d-flex align-items-center justify-content-center mb-2">
                                            <i class="fas fa-shopping-cart me-1" style="font-size: 0.75rem;"></i> Thêm Vào Giỏ
                                        </a>

                                        ${isAdmin ? `
                                            <div class="admin-bento-actions">
                                                <a href="/webbanhang/index.php?url=product/show/${prod.id}" class="btn-bento-admin view">
                                                    <i class="fas fa-eye"></i> Xem
                                                </a>
                                                <a href="/webbanhang/index.php?url=product/edit/${prod.id}" class="btn-bento-admin edit">
                                                    <i class="fas fa-sliders-h"></i> Sửa
                                                </a>
                                                <button type="button" class="btn-bento-admin delete btn-client-delete-action" data-id="${prod.id}">
                                                    <i class="fas fa-trash-alt"></i> Xóa
                                                </button>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                `;
            });
            realProductsGrid.innerHTML = html;

            // Đăng ký sự kiện click Custom Confirm cho Client-side Rendered Items
            document.querySelectorAll('.btn-client-delete-action').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = btn.getAttribute('data-id');
                    askClientConfirm("Bạn có chắc chắn muốn xóa sản phẩm này không? Thao tác này không thể hoàn tác.", function() {
                        window.location.href = `/webbanhang/index.php?url=product/delete/${id}`;
                    });
                });
            });
        } else {
            realProductsGrid.classList.add("d-none");
            emptyResultAlert.classList.remove("d-none");
        }
    }

    function getCategoryNameById(id) {
        const found = localCategories.find(c => parseInt(c.id) === parseInt(id));
        return found ? found.name : "";
    }

    apiSearchInput.addEventListener("input", function(e) {
        currentSearchQuery = e.target.value;
        filterAndRenderProducts();
    });

    initApp();
});
</script>

<?php include_once dirname(__DIR__) . '/shares/footer.php'; ?>