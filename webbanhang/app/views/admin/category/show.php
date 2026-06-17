<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container mt-5 mb-5 animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
        <div class="card-header border-secondary py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h1 class="h4 mb-0 fw-bold text-warning"><i class="fas fa-folder-open me-2"></i>Chi tiết danh mục</h1>
            <span class="badge bg-secondary border border-secondary-subtle fs-6 px-3 py-1.5 fw-bold">ID: <?php echo (int)$category->id; ?></span>
        </div>
        <div class="card-body p-4">
            
            <div class="mb-4 text-start">
                <h6 class="fw-bold text-white-50 text-uppercase small tracking-wider mb-2"><i class="fas fa-tag me-1 text-primary"></i> Tên danh mục:</h6>
                <h2 class="fw-bold text-info" style="text-shadow: 0 0 10px rgba(56, 189, 248, 0.2);">
                    <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                </h2>
            </div>

            <div class="mb-4 text-start">
                <h6 class="fw-bold text-white-50 text-uppercase small tracking-wider mb-2"><i class="fas fa-align-left me-1 text-primary"></i> Mô tả chi tiết:</h6>
                <p class="text-white bg-secondary bg-opacity-25 p-3 rounded-3 border border-secondary border-opacity-50 mb-0" style="white-space: pre-line; line-height: 1.6; min-height: 120px;">
                    <?php echo !empty($category->description) ? htmlspecialchars($category->description, ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Không có mô tả chi tiết cho danh mục này.</em>'; ?>
                </p>
            </div>

            <div class="d-flex justify-content-start pt-3 border-top border-secondary mt-4">
                <a href="/webbanhang/index.php?url=category/list" class="btn btn-outline-light px-4 fw-bold">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại danh sách
                </a>
            </div>

        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>