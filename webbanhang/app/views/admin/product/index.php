<?php include_once dirname(__DIR__, 2) . '/shares/header.php'; ?>

<div class="container-fluid my-5 text-white animate__animated animate__fadeIn" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <!-- Tiêu đề trang quản trị -->
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3 flex-wrap gap-3">
        <div class="text-start">
            <h2 class="text-warning fw-bold mb-0"><i class="fa-solid fa-boxes-stacked me-2"></i>QUẢN LÝ DANH SÁCH SẢN PHẨM (LIVE API)</h2>
            <p class="text-white-50 small mb-0">Hệ thống đồng bộ dữ liệu thông qua RESTful API thời gian thực.</p>
        </div>
        <a href="/webbanhang/index.php?url=product/add" class="btn btn-warning fw-semibold shadow-sm rounded-pill px-4">
            <i class="fa-solid fa-plus me-1"></i> Thêm sản phẩm mới
        </a>
    </div>

    <!-- Thanh lọc & Tìm kiếm nâng cao của Admin -->
    <div class="row g-3 mb-4 align-items-center text-start">
        <div class="col-md-6 col-lg-4">
            <label class="form-label text-white-50 small fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> TÌM KIẾM NHANH SẢN PHẨM</label>
            <input type="text" id="adminSearchInput" class="form-control text-white border-secondary" placeholder="Nhập tên sản phẩm cần tìm..." style="background-color: #1e293b !important; border-radius: 30px; padding: 10px 20px;">
        </div>
        <div class="col-md-6 col-lg-8 text-md-end text-start mt-md-4">
            <span class="badge bg-secondary p-2 border border-secondary" id="adminCountBadge">Đang quét kho hàng...</span>
        </div>
    </div>

    <!-- Khung xương tải dữ liệu (Skeleton) -->
    <div id="tableSkeleton" class="p-3 bg-dark bg-opacity-50 border border-secondary rounded-3">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom border-secondary border-opacity-10">
                <div class="skeleton-box" style="width: 50px; height: 50px; border-radius: 8px;"></div>
                <div class="w-100">
                    <div class="skeleton-box w-50 mb-2" style="height: 15px;"></div>
                    <div class="skeleton-box w-25" style="height: 10px;"></div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Bảng danh sách sản phẩm bằng API -->
    <div class="table-responsive bg-dark border border-secondary rounded-3 p-3 d-none" id="adminProductsTableContainer" style="background-color: #1e293b !important; border-color: #334155 !important;">
        <table class="table table-dark table-hover align-middle mb-0 text-start">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 8%">Mã sản phẩm</th>
                    <th style="width: 12%" class="text-center">Hình ảnh</th>
                    <th style="width: 25%">Tên sản phẩm</th>
                    <th style="width: 15%">Danh mục</th>
                    <th style="width: 15%">Giá niêm yết</th>
                    <th style="width: 15%">Mô tả chi tiết</th>
                    <th style="width: 10%" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody id="adminProductsTableBody">
                <!-- Dữ liệu JS API sẽ được nạp tự động vào đây -->
            </tbody>
        </table>
    </div>

    <!-- Trạng thái không có kết quả -->
    <div class="alert alert-dark text-center py-5 d-none rounded-3 border-secondary shadow-sm" id="adminEmptyAlert" style="background: #1e293b;">
        <i class="fa-solid fa-box-open fa-3x mb-3 text-muted opacity-30"></i>
        <p class="mb-0 text-secondary fw-semibold">Không tìm thấy sản phẩm nào khớp với từ khóa tìm kiếm của bạn.</p>
    </div>
</div>

<!-- 🌟 CUSTOM CONFIRMATION MODAL (TRÁNH DÙNG NATIVE confirm()) -->
<div class="modal fade" id="customConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary text-white shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-warning fw-bold"><i class="fa-solid fa-triangle-exclamation me-2 animate__animated animate__flash animate__infinite"></i>Xác nhận hành động</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start py-4">
                <p id="confirmModalMessage" class="mb-0 fs-6 text-white-50">Bạn có chắc chắn muốn thực hiện hành động này không?</p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="button" id="confirmModalBtn" class="btn btn-warning rounded-pill px-4 text-dark fw-bold">Xác nhận</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS Skeleton Shimmer */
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

<script>
document.addEventListener("DOMContentLoaded", function () {
    const PRODUCT_API_URL = "/webbanhang/index.php?url=productApi/index";
    let allProducts = [];
    let searchQuery = "";

    const searchInput = document.getElementById("adminSearchInput");
    const countBadge = document.getElementById("adminCountBadge");
    const tableContainer = document.getElementById("adminProductsTableContainer");
    const tableBody = document.getElementById("adminProductsTableBody");
    const tableSkeleton = document.getElementById("tableSkeleton");
    const emptyAlert = document.getElementById("adminEmptyAlert");

    // Reusable Custom Modal Confirmation
    function askConfirmation(message, onConfirm) {
        document.getElementById('confirmModalMessage').innerText = message;
        const confirmBtn = document.getElementById('confirmModalBtn');
        
        // Remove existing event listeners by cloning
        const newConfirmBtn = confirmBtn.cloneNode(true);
        confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

        newConfirmBtn.addEventListener('click', function() {
            const modalEl = document.getElementById('customConfirmModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            onConfirm();
        });

        const myModal = new bootstrap.Modal(document.getElementById('customConfirmModal'));
        myModal.show();
    }

    // 1. Tải danh sách sản phẩm từ API
    async function fetchAdminProducts() {
        try {
            const response = await fetch(PRODUCT_API_URL);
            if (response.ok) {
                allProducts = await response.json();
                renderTable();
            } else {
                showError("Không thể lấy dữ liệu sản phẩm từ API.");
            }
        } catch (error) {
            console.error("Lỗi kết nối API Admin: ", error);
            showError("Không thể kết nối đến máy chủ API.");
        }
    }

    // 2. Hàm vẽ bảng sản phẩm động
    function renderTable() {
        tableSkeleton.classList.add("d-none");

        const query = searchQuery.toLowerCase().trim();
        const filtered = allProducts.filter(prod => {
            return !query || 
                   (prod.name && prod.name.toLowerCase().includes(query)) ||
                   (prod.description && prod.description.toLowerCase().includes(query)) ||
                   (prod.category_name && prod.category_name.toLowerCase().includes(query));
        });

        countBadge.innerText = `Tổng kho: ${filtered.length} sản phẩm`;

        if (filtered.length > 0) {
            emptyAlert.classList.add("d-none");
            tableContainer.classList.remove("d-none");

            let html = "";
            filtered.forEach(prod => {
                const prodPrice = parseFloat(prod.price).toLocaleString('vi-VN') + ' đ';
                const imageTag = prod.image ? 
                    `<img src="/webbanhang/${prod.image}" class="img-thumbnail bg-secondary border-0 p-0" style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px;">` :
                    `<div class="d-inline-flex align-items-center justify-content-center bg-dark rounded border border-secondary text-muted" style="width: 55px; height: 55px;"><i class="fa-solid fa-image opacity-30"></i></div>`;

                html += `
                    <tr class="border-bottom border-secondary border-opacity-10">
                        <td><span class="font-monospace text-white-50">#${prod.id}</span></td>
                        <td class="text-center">${imageTag}</td>
                        <td><strong class="text-info">${prod.name}</strong></td>
                        <td><span class="badge bg-secondary p-2">${prod.category_name || 'Chưa phân loại'}</span></td>
                        <td class="fw-bold text-success">${prodPrice}</td>
                        <td>
                            <p class="text-white-50 small mb-0 text-truncate" style="max-width: 250px;" title="${prod.description || ''}">
                                ${prod.description || 'Chưa có mô tả ngắn...'}
                            </p>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="/webbanhang/index.php?url=product/edit/${prod.id}" class="btn btn-sm btn-outline-warning" title="Chỉnh sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-action" data-id="${prod.id}" title="Xóa bỏ sản phẩm">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;

            // Đăng ký sự kiện Click Custom Confirm Modal cho nút Xóa
            document.querySelectorAll('.btn-delete-action').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = btn.getAttribute('data-id');
                    askConfirmation("Bạn có chắc chắn muốn xóa sản phẩm này không? Thao tác này sẽ xóa sản phẩm vĩnh viễn khỏi kho.", function() {
                        window.location.href = `/webbanhang/index.php?url=product/delete/${id}`;
                    });
                });
            });
        } else {
            tableContainer.classList.add("d-none");
            emptyAlert.classList.remove("d-none");
        }
    }

    function showError(message) {
        tableSkeleton.classList.add("d-none");
        countBadge.innerText = "Lỗi kết nối";
        countBadge.className = "badge bg-danger p-2";
        emptyAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger text-center p-4 rounded-3";
        emptyAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> ${message}`;
        emptyAlert.classList.remove("d-none");
    }

    searchInput.addEventListener("input", function (e) {
        searchQuery = e.target.value;
        renderTable();
    });

    fetchAdminProducts();
});
</script>

<?php include_once dirname(__DIR__, 2) . '/shares/footer.php'; ?>