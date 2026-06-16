<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container mt-4 animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
        <div class="card-header bg-gradient border-secondary py-3" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h1 class="h4 mb-0 fw-bold text-white"><i class="fas fa-box-open me-2"></i>Thêm sản phẩm công nghệ mới</h1>
        </div>
        <div class="card-body p-4">
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mb-4" role="alert" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Lỗi nhập liệu:</strong>
                    <ul class="mb-0 mt-1 ps-3 small">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/webbanhang/index.php?url=product/save" enctype="multipart/form-data" onsubmit="return validateForm();">
                
                <div class="mb-3 text-start">
                    <label for="name" class="form-label text-white-50 small fw-semibold">Tên sản phẩm:</label>
                    <input type="text" id="name" name="name" class="form-control form-control-lg bg-secondary text-white border-0" placeholder="Nhập tên thiết bị công nghệ" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="description" class="form-label text-white-50 small fw-semibold">Mô tả sản phẩm:</label>
                    <textarea id="description" name="description" class="form-control bg-secondary text-white border-0" rows="4" placeholder="Nhập mô tả thông số kỹ thuật chi tiết..." required></textarea>
                </div>

                <div class="mb-3 text-start">
                    <label for="price" class="form-label text-white-50 small fw-semibold">Giá bán (VNĐ):</label>
                    <input type="number" id="price" name="price" class="form-control form-control-lg bg-secondary text-white border-0" placeholder="Ví dụ: 15000000" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="category_id" class="form-label text-white-50 small fw-semibold">Danh mục phân loại:</label>
                    <select id="category_id" name="category_id" class="form-select form-select-lg bg-secondary text-white border-0" required style="cursor: pointer;">
                        <option value="" disabled selected class="bg-dark text-white">-- Chọn danh mục sản phẩm --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>" class="bg-dark text-white">
                                <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4 text-start">
                    <label for="image" class="form-label text-white-50 small fw-semibold">Hình ảnh minh họa:</label>
                    <input type="file" id="image" name="image" class="form-control form-control-lg bg-secondary text-white border-0">
                    <div class="form-text text-white-50 small mt-1"><i class="fas fa-info-circle me-1 text-warning"></i>Chỉ nhận định dạng hình ảnh JPG, JPEG, PNG, GIF (Tối đa 10MB)</div>
                </div>

                <div class="d-flex gap-2 mt-4 pt-2 border-top border-secondary">
                    <button type="submit" class="btn btn-success px-4 fw-bold">
                        <i class="fas fa-save me-1"></i> Lưu sản phẩm
                    </button>
                    <a href="/webbanhang/index.php?url=product" class="btn btn-outline-light px-4">
                        Quay lại
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>