<?php include_once dirname(__DIR__, 2) . '/shares/header.php'; ?>

<!-- 
    Lấy ID sản phẩm linh hoạt qua cơ chế đa tầng bảo mật:
    1. Ưu tiên biến $id được Controller truyền trực tiếp vào View scope.
    2. Dự phòng các phân đoạn $urlSegments từ Router index.php.
    3. Dự phòng tham số $_GET['id'] truyền thống.
-->
<?php 
$productId = 0;
if (isset($id) && intval($id) > 0) {
    $productId = intval($id);
} elseif (isset($urlSegments[2]) && intval($urlSegments[2]) > 0) {
    $productId = intval($urlSegments[2]);
} elseif (isset($_GET['id']) && intval($_GET['id']) > 0) {
    $productId = intval($_GET['id']);
}
?>

<div class="container my-5 text-white animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card border-0 shadow-lg p-4 rounded-4" style="background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(255, 193, 7, 0.1) !important;">
        <h3 class="text-warning border-bottom border-secondary border-opacity-25 pb-3 mb-4 text-center fw-bold">
            <i class="fa-solid fa-sliders me-2"></i>CHỈNH SỬA SẢN PHẨM #<span id="productIdTitle"><?php echo $productId; ?></span> (API-DRIVEN)
        </h3>

        <!-- Khung hiển thị thông báo kết quả trả về từ API -->
        <div id="apiAlert" class="alert d-none mb-4 p-3 rounded-3" role="alert"></div>

        <!-- Khung xương tải dữ liệu (Skeleton) trước khi API trả về thông tin sản phẩm -->
        <div id="skeletonLoader">
            <div class="mb-4">
                <div class="skeleton-box w-25 mb-2" style="height: 15px;"></div>
                <div class="skeleton-box w-100" style="height: 40px; border-radius: 8px;"></div>
            </div>
            <div class="mb-4">
                <div class="skeleton-box w-25 mb-2" style="height: 15px;"></div>
                <div class="skeleton-box w-100" style="height: 40px; border-radius: 8px;"></div>
            </div>
            <div class="mb-4">
                <div class="skeleton-box w-25 mb-2" style="height: 15px;"></div>
                <div class="skeleton-box w-100" style="height: 80px; border-radius: 8px;"></div>
            </div>
        </div>

        <form id="editProductApiForm" class="d-none">
            <!-- 1. Tên sản phẩm -->
            <div class="mb-4 text-start">
                <label for="name" class="form-label fw-semibold text-white-50 ps-1">Tên sản phẩm</label>
                <input type="text" class="form-control text-white border-secondary" id="name" name="name" required style="background-color: #0f172a !important;">
            </div>

            <!-- 2. Danh mục sản phẩm (Được tải động qua API) -->
            <div class="mb-4 text-start">
                <label for="category_id" class="form-label fw-semibold text-white-50 ps-1">Danh mục sản phẩm</label>
                <select class="form-select text-white border-secondary" id="category_id" name="category_id" required style="background-color: #0f172a !important;">
                    <option value="" disabled>Đang tải danh mục từ API...</option>
                </select>
            </div>

            <!-- 3. Giá bán -->
            <div class="mb-4 text-start">
                <label for="price" class="form-label fw-semibold text-white-50 ps-1">Giá bán (VNĐ)</label>
                <input type="number" class="form-control text-white border-secondary" id="price" name="price" min="0" required style="background-color: #0f172a !important;">
            </div>

            <!-- 4. Mô tả chi tiết -->
            <div class="mb-4 text-start">
                <label for="description" class="form-label fw-semibold text-white-50 ps-1">Mô tả sản phẩm</label>
                <textarea class="form-control text-white border-secondary" id="description" name="description" rows="4" required style="background-color: #0f172a !important;"></textarea>
            </div>

            <!-- 5. URL hình ảnh -->
            <div class="mb-4 text-start">
                <label for="image" class="form-label fw-semibold text-white-50 ps-1">Đường dẫn ảnh sản phẩm (URL/Path)</label>
                <input type="text" class="form-control text-white border-secondary" id="image" name="image" style="background-color: #0f172a !important;">
            </div>

            <!-- Các nút thao tác -->
            <div class="d-flex gap-3 justify-content-end border-top border-secondary border-opacity-10 pt-4 mt-4 align-items-center">
                <a href="/webbanhang/index.php?url=product" class="btn btn-outline-secondary px-4 rounded-pill">
                    Hủy bỏ
                </a>
                <button type="submit" id="btnSubmitForm" class="btn btn-warning px-4 fw-bold text-dark rounded-pill shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Cập nhật thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* CSS Shimmer Skeleton giống list.php */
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
    
    // Sử dụng đường dẫn tương đối động an toàn tuyệt đối
    const CATEGORY_API_URL = "/webbanhang/index.php?url=categoryApi/index";
    const PRODUCT_DETAIL_API_URL = "/webbanhang/index.php?url=productApi/index/" + PRODUCT_ID;
    const PRODUCT_UPDATE_API_URL = "/webbanhang/index.php?url=productApi/index/" + PRODUCT_ID;

    const categorySelect = document.getElementById("category_id");
    const editForm = document.getElementById("editProductApiForm");
    const skeletonLoader = document.getElementById("skeletonLoader");
    const apiAlert = document.getElementById("apiAlert");
    const btnSubmit = document.getElementById("btnSubmitForm");

    // 1. Tải danh mục và tải chi tiết sản phẩm cũ song song qua API
    async function loadData() {
        if (PRODUCT_ID === 0) {
            showApiError("Mã ID sản phẩm không hợp lệ hoặc không được truyền từ Router.");
            return;
        }

        try {
            const [categoriesRes, productRes] = await Promise.all([
                fetch(CATEGORY_API_URL),
                fetch(PRODUCT_DETAIL_API_URL)
            ]);

            // Nạp danh sách danh mục
            if (categoriesRes.ok) {
                const categories = await categoriesRes.json();
                categorySelect.innerHTML = '<option value="" disabled>-- Chọn danh mục sản phẩm --</option>';
                categories.forEach(cat => {
                    const option = document.createElement("option");
                    option.value = cat.id;
                    option.innerText = cat.name;
                    categorySelect.appendChild(option);
                });
            }

            // Nạp dữ liệu cũ của sản phẩm vào form
            if (productRes.ok) {
                const product = await productRes.json();

                document.getElementById("name").value = product.name;
                document.getElementById("price").value = product.price;
                document.getElementById("description").value = product.description;
                document.getElementById("image").value = product.image || '';
                
                // Chọn đúng danh mục cũ của sản phẩm
                if (product.category_id) {
                    categorySelect.value = product.category_id;
                }

                // Ẩn skeleton, hiện form thật
                skeletonLoader.classList.add("d-none");
                editForm.classList.remove("d-none");
            } else {
                showApiError("Không tìm thấy sản phẩm yêu cầu trong cơ sở dữ liệu.");
            }

        } catch (error) {
            console.error("Lỗi khi kết nối Live API: ", error);
            showApiError("Lỗi hệ thống: Không thể kết nối với RESTful API máy chủ.");
        }
    }

    function showApiError(message) {
        apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
        apiAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> ${message}`;
        apiAlert.classList.remove("d-none");
        skeletonLoader.classList.add("d-none");
    }

    // 2. Xử lý cập nhật thay đổi qua API bằng Fetch PUT
    editForm.addEventListener("submit", async function (e) {
        e.preventDefault();

        const payload = {
            name: document.getElementById("name").value.trim(),
            category_id: document.getElementById("category_id").value,
            price: parseFloat(document.getElementById("price").value),
            description: document.getElementById("description").value.trim(),
            image: document.getElementById("image").value.trim()
        };

        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Đang cập nhật...';

        try {
            const response = await fetch(PRODUCT_UPDATE_API_URL, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (response.status === 200) {
                apiAlert.className = "alert alert-success bg-success bg-opacity-15 border-success text-success p-3 rounded-3";
                apiAlert.innerHTML = `<i class="fa-solid fa-circle-check me-2"></i> ${result.message || 'Cập nhật sản phẩm thành công!'}`;
                apiAlert.classList.remove("d-none");

                window.scrollTo({ top: 0, behavior: 'smooth' });

                setTimeout(() => {
                    window.location.href = "/webbanhang/index.php?url=product";
                }, 1500);

            } else {
                apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
                apiAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> ${result.message || 'Có lỗi xảy ra.'}`;
                apiAlert.classList.remove("d-none");
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Cập nhật thay đổi';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

        } catch (error) {
            console.error("Lỗi khi cập nhật sản phẩm qua API: ", error);
            apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
            apiAlert.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Không thể gửi yêu cầu cập nhật API.';
            apiAlert.classList.remove("d-none");
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Cập nhật thay đổi';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    loadData();
});
</script>

<?php include_once dirname(__DIR__, 2) . '/shares/footer.php'; ?>