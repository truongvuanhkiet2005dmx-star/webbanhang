<?php 
// Đảm bảo SessionHelper luôn luôn được nạp thành công dù URL ở bất kỳ cấp độ nào
if (!class_exists('SessionHelper')) {
    if (defined('ROOT_PATH')) {
        require_once ROOT_PATH . 'app/helpers/SessionHelper.php';
    } else {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/helpers/SessionHelper.php';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebBanHang Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #111115 0%, #1e1e24 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            font-size: 0.65rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase tracking-wider" href="/webbanhang/index.php?url=product">
                <i class="fa-solid fa-cubes text-warning me-2"></i>Web<span class="text-warning">BanHang</span>
            </a>
            
            <button class="navbar-toggler border-0" type="submit" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="/webbanhang/index.php?url=product">
                            <i class="fa-solid fa-house me-1"></i> Trang chủ
                        </a>
                    </div>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="/webbanhang/index.php?url=category/list">
                            <i class="fa-solid fa-list me-1"></i> Danh mục
                        </a>
                    </li>
                    
                    <?php if (class_exists('SessionHelper') && SessionHelper::isAdmin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-gear me-1"></i> Quản trị hệ thống
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-menu-item dropdown-item" href="/webbanhang/index.php?url=product/add"><i class="fa-solid fa-plus me-2"></i>Thêm sản phẩm</a></li>
                                <li><a class="dropdown-menu-item dropdown-item" href="/webbanhang/index.php?url=category/add"><i class="fa-solid fa-folder-plus me-2"></i>Thêm danh mục</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <div class="d-flex align-items-center gap-4">
                    <a href="/webbanhang/index.php?url=product/cart" class="text-white position-relative me-2">
                        <i class="fa-solid fa-cart-shopping fa-lg"></i>
                        <?php 
                            $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                            if ($cartCount > 0): 
                        ?>
                            <span class="badge rounded-pill bg-danger cart-badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>

                    <span class="vertical-divider border-end border-secondary h-75"></span>
                    
                    <?php if (class_exists('SessionHelper') && SessionHelper::isLoggedIn()): ?>
                        <div class="dropdown">
                            <a class="btn btn-outline-warning btn-sm dropdown-toggle px-3" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle me-1"></i> Chào, <?php echo htmlspecialchars(SessionHelper::getUsername()); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                                <!-- 🔥 ĐÃ SỬA: Thay href="#!" bằng link dẫn chuẩn về trang profile tự nhập -->
                                <li><a class="dropdown-item" href="/webbanhang/index.php?url=account/profile"><i class="fa-solid fa-id-card me-2"></i>Hồ sơ cá nhân</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/webbanhang/index.php?url=account/logout"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="btn-group gap-2">
                            <a href="/webbanhang/index.php?url=account/login" class="btn btn-sm btn-outline-light px-3">Đăng nhập</a>
                            <a href="/webbanhang/index.php?url=account/register" class="btn btn-sm btn-warning px-3 fw-semibold">Đăng ký</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>

    <div class="container" style="min-height: 70vh;">