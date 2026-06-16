<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* CSS Tối ưu hóa màu sắc thanh tiêu đề và nút bấm */
    .category-header-box {
        background: #1e293b !important; /* Nền tối hẳn để làm nổi bật nút bấm */
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 25px;
    }

    /* Hiệu ứng nút bấm xanh ngọc phát sáng cao cấp không lo bị mờ */
    .btn-emerald-glow {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        color: #ffffff !important;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: none !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-emerald-glow:hover {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6) !important;
        transform: translateY(-2px);
    }
</style>

<div class="container mt-3 animate__animated animate__fadeIn" style="max-width: 1000px;">
    
    <div class="d-flex justify-content-between align-items-center category-header-box gap-3 shadow-sm">
        <div>
            <h1 class="h3 text-white fw-bold mb-1">
                <i class="fas fa-folder-open text-warning me-2"></i>Cấu Hình Danh Mục
            </h1>
            <p class="text-white-50 small mb-0">Quản lý phân loại các nhóm sản phẩm trong hệ thống database</p>
        </div>
        
        <a href="/webbanhang/index.php?url=category/add" class="btn btn-emerald-glow fw-bold px-4 py-2.5 rounded-3 d-flex align-items-center gap-2">
            <i class="fas fa-plus-circle" style="font-size: 1rem;"></i> Thêm danh mục mới
        </a>
    </div>

    <?php if (!empty($categories)): ?>
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="text-white text-uppercase" style="background: linear-gradient(135deg, #111115 0%, #2c3e50 100%); font-size: 0.85rem; letter-spacing: 0.5px;">
                        <tr>
                            <th class="text-center py-3" style="width: 10%;">ID Vùng</th>
                            <th class="py-3" style="width: 25%;">Tên danh mục</th>
                            <th class="py-3" style="width: 45%;">Mô tả chi tiết</th>
                            <th class="text-center py-3" style="width: 20%;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr style="transition: all 0.2s ease;">
                                <td class="text-center py-3">
                                    <span class="badge bg-light text-dark border border-secondary-subtle px-2 py-1 fw-bold">
                                        #<?php echo $category->id; ?>
                                    </span>
                                </td>
                                
                                <td class="py-3">
                                    <a href="/webbanhang/index.php?url=category/show/<?php echo $category->id; ?>" class="fw-bold text-decoration-none text-primary d-flex align-items-center gap-2 link-hover">
                                        <i class="fas fa-hashtag text-secondary small"></i>
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </td>
                                
                                <td class="py-3 text-secondary">
                                    <span class="small bg-light px-2 py-1 rounded-2 text-dark d-inline-block" style="max-width: 100%;">
                                        <?php echo !empty($category->description) ? htmlspecialchars($category->description, ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Chưa có mô tả</em>'; ?>
                                    </span>
                                </td>
                                
                                <td class="text-center py-3">
                                    <div class="btn-group shadow-sm" role="group">
                                        <a href="/webbanhang/index.php?url=category/show/<?php echo $category->id; ?>" class="btn btn-info btn-sm px-2 fw-semibold text-dark">
                                            <i class="fas fa-eye me-1"></i>Xem
                                        </a>

                                        <a href="/webbanhang/index.php?url=category/edit/<?php echo $category->id; ?>" class="btn btn-warning btn-sm px-2 fw-semibold text-dark">
                                            <i class="fas fa-edit me-1"></i>Sửa
                                        </a>

                                        <a href="/webbanhang/index.php?url=category/delete/<?php echo $category->id; ?>" 
                                           class="btn btn-danger btn-sm px-2 fw-semibold btn-delete-custom text-white"
                                           data-name="<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>">
                                            <i class="fas fa-trash-alt me-1"></i>Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow rounded-4 p-5 text-center bg-white">
            <div class="text-muted mb-3">
                <i class="fas fa-folder-open display-1 text-secondary-subtle"></i>
            </div>
            <h4 class="fw-bold text-dark">Hệ thống cơ sở dữ liệu trống</h4>
            <p class="text-muted small">Hiện chưa có danh mục phân loại nào được khởi tạo trên máy chủ.</p>
            <div class="mt-3">
                <a href="/webbanhang/index.php?url=category/add" class="btn btn-emerald-glow btn-sm px-4 fw-bold shadow-sm">
                    Khởi tạo ngay
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .table tbody tr:hover {
        background-color: rgba(248, 249, 250, 0.85) !important;
        transform: scale(1.005);
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
    .link-hover:hover {
        color: #e67e22 !important;
        text-shadow: 0 0 1px rgba(230,126,34,0.2);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete-custom');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); 
            const deleteUrl = this.getAttribute('href');
            const categoryName = this.getAttribute('data-name');
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Xác nhận xóa vùng dữ liệu?',
                    html: `Bạn có chắc chắn muốn xóa danh mục <b class="text-warning">${categoryName}</b> không?<br><small class="text-danger">Cảnh báo: Toàn bộ sản phẩm liên kết có thể bị ảnh hưởng!</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#7f8c8d',
                    confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Đúng vậy, Xóa nó!',
                    cancelButtonText: 'Hủy bỏ',
                    background: '#1e1e24',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Đang thực thi lệnh xóa...',
                            background: '#1e1e24',
                            color: '#fff',
                            didOpen: () => { Swal.showLoading(); }
                        });
                        window.location.href = deleteUrl;
                    }
                });
            } else {
                if (confirm(`Bạn có chắc chắn muốn xóa danh mục ${categoryName}?`)) {
                    window.location.href = deleteUrl;
                }
            }
        });
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>