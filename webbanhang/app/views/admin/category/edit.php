<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container mt-5 mb-5 animate__animated animate__fadeIn" style="max-width: 600px;">
    <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
        <div class="card-header bg-gradient border-secondary py-3" style="background: linear-gradient(135deg, #d35400 0%, #f39c12 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h1 class="h4 mb-0 fw-bold text-white"><i class="fas fa-edit me-2"></i>Chỉnh sửa danh mục</h1>
        </div>
        <div class="card-body p-4">
            
            <?php if (!empty($errors) && is_array($errors)): ?>
                <div class="alert alert-danger mb-4" role="alert" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Lỗi nhập liệu:</strong>
                    <ul class="mb-0 mt-1 ps-3 small">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/webbanhang/index.php?url=category/update">
                
                <input type="hidden" name="id" value="<?php echo (int)$category->id; ?>">

                <div class="mb-3 text-start">
                    <label for="name" class="form-label text-white-50 small fw-semibold">Tên danh mục:</label>
                    <input type="text" id="name" name="name" class="form-control form-control-lg bg-secondary text-white border-0" 
                           value="<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="off">
                </div>

                <div class="mb-3 text-start">
                    <label for="description" class="form-label text-white-50 small fw-semibold">Mô tả danh mục:</label>
                    <textarea id="description" name="description" class="form-control bg-secondary text-white border-0" rows="4" required><?php echo htmlspecialchars($category->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="d-flex gap-2 mt-4 pt-2 border-top border-secondary justify-content-start">
                    <button type="submit" class="btn btn-warning px-4 fw-bold text-dark me-2">
                        <i class="fas fa-save me-1"></i> Lưu thay đổi
                    </button>
                    <a href="/webbanhang/index.php?url=category/list" class="btn btn-outline-light px-4">
                        Quay lại
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>