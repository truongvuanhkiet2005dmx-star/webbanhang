<?php include_once dirname(__DIR__, 2) . '/shares/header.php'; ?>

<!-- Lấy ID sản phẩm trực tiếp từ Router url -->
<?php 
$productId = isset($urlSegments[2]) ? intval($urlSegments[2]) : 0; 
?>

<div class="container my-5 text-white animate__animated animate__fadeIn" style="max-width: 600px;">
    <div class="card border-0 shadow-lg p-4 rounded-4" style="background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(239, 68, 68, 0.2) !important;">
        <h3 class="text-danger border-bottom border-secondary border-opacity-25 pb-3 mb-4 text-center fw-bold">
            <i class="fa-solid fa-triangle-exclamation me-2 animate__animated animate__flash animate__infinite" style="--animate-duration: 2s;"></i>CẢNH BÁO XÓA SẢN PHẨM
        </h3>

        <!-- Khung hiển thị thông báo kết quả trả về từ API -->
        <div id="apiAlert" class="alert d-none mb-4 p-3 rounded-3" role="alert"></div>

        <!-- Khung xương tải thông tin sản phẩm -->
        <div id="skeletonLoader">
            <div class="d-flex align-items-center gap-3 p-3 bg-dark bg-opacity-20 rounded border border-secondary border-opacity-10">
                <div class="skeleton-box" style="width: 80px; height: 80px; border-radius: 8px;"></div>
                <div class="w-75">
                    <div class="skeleton-box w-75 mb-2" style="height: 20px;"></div>
                    <div class="skeleton-box w-50" style="height: 15px;"></div>
                </div>
            </div>
        </div>

        <!-- Khối hiển thị thông tin sản phẩm sẽ bị xóa -->
        <div id="deleteConfirmationBox" class="d-none">
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger mb-4 p-3 rounded-3 text-start">
                <h6 class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-2"></i>Hành động này không thể khôi phục!</h6>
                <p class="mb-0 small text-white-50">Sản phẩm này cùng với các hình ảnh liên kết sẽ được gỡ bỏ vĩnh viễn khỏi hệ thống quản lý kho.</p>
            </div>

            <div class="d-flex align-items-center gap-3 p-3 mb-4 rounded border border-secondary border-opacity-10" style="background-color: rgba(15, 23, 42, 0.5);">
                <div id="productThumbContainer">
                    <!-- Ảnh sản phẩm nạp từ API -->
                </div>
                <div class="text-start">
                    <h5 id="productName" class="fw-bold text-info mb-1">Đang nạp...</h5>
                    <p class="mb-0 text-white-50 small">Giá niêm yết: <span id="productPrice" class="text-success fw-semibold">0đ</span></p>
                    <p class="mb-0 text-white-50 small">Danh mục: <span id="productCategory" class="badge bg-secondary p-1">---</span></p>
                </div>
            </div>

            <!-- Các nút thao tác -->
            <div class="d-flex gap-3 justify-content-end border-top border-secondary border-opacity-10 pt-4">
                <a href="/webbanhang/index.php?url=product" class="btn btn-outline-secondary px-4 rounded-pill">
                    Hủy và Quay lại
                </a>
                <button type="button" id="btnConfirmDelete" class="btn btn-danger px-4 fw-bold rounded-pill shadow-sm">
                    <i class="fa-solid fa-trash-can me-1"></i> Xác nhận xóa vĩnh viễn
                </button>
            </div>
        </div>

    </div>
</div>

<style>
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
    const PRODUCT_ID = <?php echo $productId; ?>;
    const PRODUCT_DETAIL_API_URL = "/webbanhang/index.php?url=productApi/index/" + PRODUCT_ID;
    const PRODUCT_DELETE_API_URL = "/webbanhang/index.php?url=productApi/index/" + PRODUCT_ID;

    const skeletonLoader = document.getElementById("skeletonLoader");
    const deleteConfirmationBox = document.getElementById("deleteConfirmationBox");
    const productThumbContainer = document.getElementById("productThumbContainer");
    const productName = document.getElementById("productName");
    const productPrice = document.getElementById("productPrice");
    const productCategory = document.getElementById("productCategory");
    const btnConfirmDelete = document.getElementById("btnConfirmDelete");
    const apiAlert = document.getElementById("apiAlert");

    // 1. Tải thông tin sản phẩm từ API
    async function loadProductInfo() {
        try {
            const response = await fetch(PRODUCT_DETAIL_API_URL);
            if (response.ok) {
                const product = await response.json();

                productName.innerText = product.name;
                productPrice.innerText = parseFloat(product.price).toLocaleString('vi-VN') + ' đ';
                productCategory.innerText = product.category_name || 'Thiết bị';

                if (product.image) {
                    productThumbContainer.innerHTML = `
                        <img src="/webbanhang/${product.image}" class="img-thumbnail bg-dark border-secondary rounded" style="width: 70px; height: 70px; object-fit: cover;">
                    `;
                } else {
                    productThumbContainer.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center bg-dark border-secondary rounded text-muted" style="width: 70px; height: 70px;">
                            <i class="fa-solid fa-image opacity-30"></i>
                        </div>
                    `;
                }

                skeletonLoader.classList.add("d-none");
                deleteConfirmationBox.classList.remove("d-none");
            } else {
                apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
                apiAlert.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Không thể nạp thông tin sản phẩm. Vui lòng thử lại.';
                apiAlert.classList.remove("d-none");
                skeletonLoader.classList.add("d-none");
            }
        } catch (error) {
            console.error("Lỗi khi nạp dữ liệu xóa: ", error);
            apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
            apiAlert.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Lỗi kết nối API máy chủ.';
            apiAlert.classList.remove("d-none");
            skeletonLoader.classList.add("d-none");
        }
    }

    // 2. Thực thi xóa bằng Live API (DELETE Method)
    btnConfirmDelete.addEventListener("click", async function () {
        btnConfirmDelete.disabled = true;
        btnConfirmDelete.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Đang xóa dữ liệu...';

        try {
            const response = await fetch(PRODUCT_DELETE_API_URL, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                }
            });

            const result = await response.json();

            if (response.status === 200) {
                apiAlert.className = "alert alert-success bg-success bg-opacity-15 border-success text-success p-3 rounded-3 animate__animated animate__pulse";
                apiAlert.innerHTML = `<i class="fa-solid fa-circle-check me-2"></i> ${result.message || 'Đã xóa sản phẩm thành công!'}`;
                apiAlert.classList.remove("d-none");
                
                deleteConfirmationBox.classList.add("d-none");
                
                setTimeout(() => {
                    window.location.href = "/webbanhang/index.php?url=product";
                }, 1500);
            } else {
                apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
                apiAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> ${result.message || 'Lỗi khi thực thi yêu cầu xóa.'}`;
                apiAlert.classList.remove("d-none");
                btnConfirmDelete.disabled = false;
                btnConfirmDelete.innerHTML = '<i class="fa-solid fa-trash-can me-1"></i> Xác nhận xóa vĩnh viễn';
            }
        } catch (error) {
            console.error("Lỗi kết nối DELETE API: ", error);
            apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
            apiAlert.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Lỗi máy chủ: Không thể hoàn tất yêu cầu xóa.';
            apiAlert.classList.remove("d-none");
            btnConfirmDelete.disabled = false;
            btnConfirmDelete.innerHTML = '<i class="fa-solid fa-trash-can me-1"></i> Xác nhận xóa vĩnh viễn';
        }
    });

    loadProductInfo();
});
</script>

<?php include_once dirname(__DIR__, 2) . '/shares/footer.php'; ?>