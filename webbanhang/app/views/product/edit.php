<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container mt-4 animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
        <div class="card-header bg-gradient border-secondary py-3" style="background: linear-gradient(135deg, #d35400 0%, #f39c12 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h1 class="h4 mb-0 fw-bold text-white"><i class="fas fa-sliders-h me-2"></i>Chỉnh sửa cấu hình sản phẩm</h1>
        </div>
        <div class="card-body p-4">
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mb-4" role="alert" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Lỗi cập nhật:</strong>
                    <ul class="mb-0 mt-1 ps-3 small">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/webbanhang/index.php?url=product/update" enctype="multipart/form-data" onsubmit="return validateForm();">
                
                <input type="hidden" name="id" value="<?php echo intval($product->id); ?>">

                <div class="mb-3 text-start">
                    <label for="name" class="form-label text-white-50 small fw-semibold">Tên sản phẩm:</label>
                    <input type="text" id="name" name="name" class="form-control form-control-lg bg-secondary text-white border-0" 
                           value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="description" class="form-label text-white-50 small fw-semibold">Mô tả thông số kỹ thuật:</label>
                    <textarea id="description" name="description" class="form-control bg-secondary text-white border-0" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="mb-3 text-start">
                    <label for="price" class="form-label text-white-50 small fw-semibold">Giá bán cập nhật (VNĐ):</label>
                    <input type="number" id="price" name="price" class="form-control form-control-lg bg-secondary text-white border-0" 
                           value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="category_id" class="form-label text-white-50 small fw-semibold">Danh mục phân loại:</label>
                    <select id="category_id" name="category_id" class="form-select form-select-lg bg-secondary text-white border-0" required style="cursor: pointer;">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>" class="bg-dark text-white" <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4 text-start">
                    <label for="image" class="form-label text-white-50 small fw-semibold">Hình ảnh sản phẩm:</label>
                    
                    <div class="mb-3 p-2 border border-secondary border-opacity-50 rounded-3 d-inline-block bg-secondary bg-opacity-10">
                        <span class="d-block text-white-50 small mb-1">Ảnh hiện tại:</span>
                        <?php if (!empty($product->image) && file_exists($product->image)): ?>
                            <img src="/webbanhang/<?php echo $product->image; ?>" alt="Current Product" style="max-width: 120px; border-radius: 8px; object-fit: cover;">
                        <?php else: ?>
                            <span class="text-muted small"><i class="fas fa-image me-1"></i>Chưa có ảnh</span>
                        <?php endif; ?>
                    </div>

                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    
                    <input type="file" id="image" name="image" class="form-control form-control-lg bg-secondary text-white border-0">
                    <div class="form-text text-white-50 small mt-1"><i class="fas fa-info-circle me-1 text-warning"></i>Chọn file mới nếu muốn thay đổi hình ảnh (JPG, JPEG, PNG, GIF).</div>
                </div>

                <div class="d-flex gap-2 mt-4 pt-2 border-top border-secondary">
                    <button type="submit" class="btn btn-warning px-4 fw-bold text-dark">
                        <i class="fas fa-save me-1"></i> Lưu thay đổi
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