<?php include_once dirname(__DIR__, 2) . '/shares/header.php'; ?>

<div class="container my-5 text-white animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card border-0 shadow-lg p-4 rounded-4" style="background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(255, 193, 7, 0.1) !important;">
        <h3 class="text-warning border-bottom border-secondary border-opacity-25 pb-3 mb-4 text-center fw-bold">
            <i class="fa-solid fa-box-open me-2"></i>THÊM SẢN PHẨM MỚI (LIVE API)
        </h3>

        <!-- Khung hiển thị thông báo kết quả trả về từ API -->
        <div id="apiAlert" class="alert d-none mb-4 p-3 rounded-3" role="alert"></div>

        <form id="addProductApiForm">
            <!-- 1. Tên sản phẩm -->
            <div class="mb-4 text-start">
                <label for="name" class="form-label fw-semibold text-white-50 ps-1">Tên sản phẩm</label>
                <input type="text" class="form-control text-white border-secondary" id="name" name="name" placeholder="Ví dụ: Giày Chạy Bộ Siêu Êm" required style="background-color: #0f172a !important;">
            </div>

            <!-- 2. Danh mục sản phẩm (Được tải động qua API) -->
            <div class="mb-4 text-start">
                <label for="category_id" class="form-label fw-semibold text-white-50 ps-1">Danh mục sản phẩm</label>
                <select class="form-select text-white border-secondary" id="category_id" name="category_id" required style="background-color: #0f172a !important;">
                    <option value="" disabled selected>Đang tải danh mục từ API...</option>
                </select>
            </div>

            <!-- 3. Giá bán -->
            <div class="mb-4 text-start">
                <label for="price" class="form-label fw-semibold text-white-50 ps-1">Giá bán (VNĐ)</label>
                <input type="number" class="form-control text-white border-secondary" id="price" name="price" min="0" placeholder="Ví dụ: 1500000" required style="background-color: #0f172a !important;">
            </div>

            <!-- 4. Mô tả chi tiết -->
            <div class="mb-4 text-start">
                <label for="description" class="form-label fw-semibold text-white-50 ps-1">Mô tả sản phẩm</label>
                <textarea class="form-control text-white border-secondary" id="description" name="description" rows="4" placeholder="Nhập đặc điểm nổi bật của sản phẩm..." required style="background-color: #0f172a !important;"></textarea>
            </div>

            <!-- 5. URL hình ảnh -->
            <div class="mb-4 text-start">
                <label for="image" class="form-label fw-semibold text-white-50 ps-1">Đường dẫn ảnh sản phẩm (URL/Path)</label>
                <input type="text" class="form-control text-white border-secondary" id="image" name="image" placeholder="Ví dụ: uploads/nike_air.png" style="background-color: #0f172a !important;">
                <small class="text-muted d-block mt-1 ps-1">Bạn có thể nạp tạm đường dẫn ảnh tĩnh để test API.</small>
            </div>

            <!-- Các nút thao tác -->
            <div class="d-flex gap-3 justify-content-end border-top border-secondary border-opacity-10 pt-4 mt-4">
                <a href="/webbanhang/index.php?url=product" class="btn btn-outline-secondary px-4 rounded-pill">
                    Hủy bỏ
                </a>
                <button type="submit" id="btnSubmitForm" class="btn btn-warning px-4 fw-bold text-dark rounded-pill shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Lưu sản phẩm
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const CATEGORY_API_URL = "/webbanhang/index.php?url=categoryApi/index";
    const PRODUCT_API_URL = "/webbanhang/index.php?url=productApi/index";

    const categorySelect = document.getElementById("category_id");
    const addForm = document.getElementById("addProductApiForm");
    const apiAlert = document.getElementById("apiAlert");
    const btnSubmit = document.getElementById("btnSubmitForm");

    // 1. Tải danh mục qua Category API khi load trang
    async function loadCategories() {
        try {
            const response = await fetch(CATEGORY_API_URL);
            if (response.ok) {
                const categories = await response.json();
                categorySelect.innerHTML = '<option value="" disabled selected>-- Chọn danh mục sản phẩm --</option>';
                categories.forEach(cat => {
                    const option = document.createElement("option");
                    option.value = cat.id;
                    option.innerText = cat.name;
                    categorySelect.appendChild(option);
                });
            } else {
                categorySelect.innerHTML = '<option value="">Lỗi tải danh mục</option>';
            }
        } catch (error) {
            console.error("Lỗi kết nối API danh mục: ", error);
            categorySelect.innerHTML = '<option value="">Không kết nối được API</option>';
        }
    }

    // 2. Xử lý gửi Form thêm mới qua API bằng Fetch POST
    addForm.addEventListener("submit", async function (e) {
        e.preventDefault();

        // Thu thập thông tin từ các ô nhập liệu
        const payload = {
            name: document.getElementById("name").value.trim(),
            category_id: document.getElementById("category_id").value,
            price: parseFloat(document.getElementById("price").value),
            description: document.getElementById("description").value.trim(),
            image: document.getElementById("image").value.trim()
        };

        // Vô hiệu hóa nút bấm tránh spam double-click
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Đang xử lý...';

        try {
            const response = await fetch(PRODUCT_API_URL, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (response.status === 201) {
                // Hiển thị thông báo thành công xanh ngọc
                apiAlert.className = "alert alert-success bg-success bg-opacity-15 border-success text-success p-3 rounded-3";
                apiAlert.innerHTML = `<i class="fa-solid fa-circle-check me-2"></i> ${result.message || 'Thêm sản phẩm thành công!'}`;
                apiAlert.classList.remove("d-none");

                // Reset form nhập liệu
                addForm.reset();

                // Chuyển hướng về trang danh sách sau 1.5 giây để khách xem
                setTimeout(() => {
                    window.location.href = "/webbanhang/index.php?url=product";
                }, 1500);

            } else {
                // Hiển thị thông báo lỗi đỏ
                apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
                apiAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> ${result.message || 'Có lỗi xảy ra khi xử lý.'}`;
                apiAlert.classList.remove("d-none");
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Lưu sản phẩm';
            }

        } catch (error) {
            console.error("Lỗi kết nối Product API: ", error);
            apiAlert.className = "alert alert-danger bg-danger bg-opacity-15 border-danger text-danger p-3 rounded-3";
            apiAlert.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Không thể kết nối đến máy chủ API.';
            apiAlert.classList.remove("d-none");
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Lưu sản phẩm';
        }
    });

    loadCategories();
});
</script>

<?php include_once dirname(__DIR__, 2) . '/shares/footer.php'; ?>