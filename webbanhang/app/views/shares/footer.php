</div> <footer class="bg-dark text-white mt-5 py-4 border-top border-secondary" style="background: linear-gradient(135deg, #1e1e24 0%, #111115 100%); box-shadow: 0 -5px 20px rgba(0,0,0,0.3);">
        <div class="container text-center">
            <div class="mb-2">
                <span class="badge bg-gradient bg-warning text-dark px-3 py-2 fw-bold tracking-wider shadow-sm text-uppercase" style="font-size: 0.75rem;">
                    <i class="fas fa-terminal me-1"></i> Mode: Developer Environment
                </span>
            </div>
            <p class="mb-1 fw-semibold">&copy; <?php echo date('Y'); ?> <span class="text-warning">WebBanHang</span> Enterprise. All Rights Reserved.</p>
            <small class="text-muted text-uppercase tracking-widest" style="font-size: 0.7rem;">
                Core Engine v2.1.0 <span class="mx-1">|</span> Kiến trúc MVC PHP Core thuần <span class="mx-1">|</span> Crafted with Bootstrap 5
            </small>
        </div>
    </footer>

    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>

    <script>
        /**
         * Hàm kiểm tra dữ liệu Form phía Client bằng SweetAlert2
         */
        function validateForm() {
            let name = document.getElementById('name');
            let price = document.getElementById('price');
            let description = document.getElementById('description');
            
            // 1. Kiểm tra trường Tên (Dùng chung cho cả sản phẩm lẫn danh mục)
            if (name && name.value.trim() === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Dữ liệu không hợp lệ!',
                    text: 'Tên không được để trống hoặc chỉ chứa khoảng trắng!',
                    confirmButtonColor: '#e67e22',
                    background: '#1e1e24',
                    color: '#fff',
                    willClose: () => { name.focus(); }
                });
                return false;
            }
            
            // 2. Kiểm tra trường Giá bán (Chỉ áp dụng với Form có trường price)
            if (price && (price.value.trim() === "" || isNaN(price.value) || parseFloat(price.value) < 0)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cảnh báo giá bán!',
                    text: 'Giá bán phải là một con số hợp lệ và không được nhỏ hơn 0!',
                    confirmButtonColor: '#d33',
                    background: '#1e1e24',
                    color: '#fff',
                    willClose: () => { price.focus(); }
                });
                return false;
            }

            // 3. ĐÃ BỔ SUNG: Kiểm tra trường Mô tả sản phẩm/danh mục
            if (description && description.value.trim() === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Thiếu thông tin!',
                    text: 'Vui lòng nhập nội dung mô tả chi tiết!',
                    confirmButtonColor: '#e67e22',
                    background: '#1e1e24',
                    color: '#fff',
                    willClose: () => { description.focus(); }
                });
                return false;
            }

            // Hiệu ứng Loading chuyên nghiệp khi Form hợp lệ
            Swal.fire({
                title: 'Đang xử lý dữ liệu...',
                html: 'Vui lòng chờ trong giây lát hệ thống đang ghi nhận...',
                timerProgressBar: true,
                background: '#1e1e24',
                color: '#fff',
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            return true; 
        }

        // TỰ ĐỘNG BẮT THÔNG BÁO FLASH TỪ PHP SANG SWEETALERT2
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (class_exists('SessionHelper')): ?>
                <?php if ($successMsg = SessionHelper::getFlash('success')): ?>
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: '<?php echo $successMsg; ?>',
                        timer: 3000,
                        background: '#1e1e24',
                        color: '#fff',
                        showConfirmButton: false
                    });
                <?php endif; ?>

                <?php if ($errorMsg = SessionHelper::getFlash('danger')): ?>
                    Swal.fire({
                        icon: 'error',
                        title: 'Thất bại!',
                        text: '<?php echo $errorMsg; ?>',
                        background: '#1e1e24',
                        color: '#fff',
                        confirmButtonColor: '#d33'
                    });
                <?php endif; ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>