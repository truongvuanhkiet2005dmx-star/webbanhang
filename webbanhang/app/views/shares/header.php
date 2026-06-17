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
    <title>WebBanHang Store - Dòng Chảy Công Nghệ</title>
    <!-- CSS Bootstrap 5 & FontAwesome 6 sắc nét -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a; /* Nền Slate tối đồng bộ Cyberpunk */
            color: #f8fafc;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .navbar-brand-premium {
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
            background: linear-gradient(45deg, #ffc107, #ff9800);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s ease;
        }

        .navbar-brand-premium:hover {
            transform: scale(1.02);
        }

        .nav-link-custom {
            font-weight: 600;
            font-size: 0.9rem;
            color: #94a3b8 !important;
            padding: 8px 16px !important;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .nav-link-custom:hover {
            color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.08);
        }

        .nav-link-custom.active-route {
            color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.12);
        }

        /* Huy hiệu giỏ hàng */
        .cart-icon-wrapper {
            position: relative;
            background: rgba(255, 255, 255, 0.04);
            padding: 10px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.3s ease;
        }

        .cart-icon-wrapper:hover {
            background: rgba(255, 193, 7, 0.1);
            border-color: rgba(255, 193, 7, 0.3);
            color: #ffc107 !important;
        }

        .cart-badge-neon {
            position: absolute;
            top: -2px;
            right: -2px;
            font-size: 0.65rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
            padding: 4px 7px;
            border-radius: 50%;
        }

        /* Phân cách menu */
        .divider-custom {
            height: 24px;
            width: 1px;
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Dropdown menu quản trị */
        .dropdown-menu-custom {
            background-color: #1e293b !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5) !important;
            padding: 8px !important;
        }

        .dropdown-item-custom {
            font-weight: 500;
            font-size: 0.88rem;
            color: #cbd5e1 !important;
            padding: 10px 16px !important;
            border-radius: 8px !important;
            transition: all 0.2s ease;
        }

        .dropdown-item-custom:hover {
            background-color: rgba(255, 193, 7, 0.1) !important;
            color: #ffc107 !important;
        }

        .dropdown-divider-custom {
            border-color: rgba(255, 255, 255, 0.06) !important;
        }

        /* Nút đăng nhập / đăng ký nhanh */
        .btn-auth-outline {
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: transparent;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 30px;
            padding: 8px 18px;
            transition: all 0.3s ease;
        }

        .btn-auth-outline:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
        }

        .btn-auth-gold {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: #0f172a !important;
            font-weight: 700;
            font-size: 0.85rem;
            border-radius: 30px;
            padding: 8px 20px;
            border: none;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.25);
            transition: all 0.3s ease;
        }

        .btn-auth-gold:hover {
            box-shadow: 0 6px 18px rgba(255, 193, 7, 0.4);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5 py-3 sticky-top">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand navbar-brand-premium d-flex align-items-center" href="/webbanhang/index.php?url=product">
                <i class="fa-solid fa-cubes text-warning me-2"></i>WEBBANHANG
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Left navigation menu items -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/webbanhang/index.php?url=product">
                            <i class="fa-solid fa-house me-1"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/webbanhang/index.php?url=category/list">
                            <i class="fa-solid fa-list me-1"></i> Danh mục
                        </a>
                    </li>
                    
                    <!-- Admin Dropdown Area -->
                    <?php if (class_exists('SessionHelper') && SessionHelper::isAdmin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle nav-link-custom text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-gear me-1"></i> Hệ thống Quản trị
                            </a>
                            <ul class="dropdown-menu dropdown-menu-custom shadow" aria-labelledby="adminDropdown">
                                <li>
                                    <a class="dropdown-item dropdown-item-custom text-success fw-bold" href="/webbanhang/index.php?url=admin/dashboard">
                                        <i class="fa-solid fa-chart-line me-2"></i>Admin Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider dropdown-divider-custom"></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=product/add"><i class="fa-solid fa-boxes-stacked me-2"></i>Quản lý Sản phẩm</a></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=category/add"><i class="fa-solid fa-folder-tree me-2"></i>Quản lý Danh mục</a></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=order/index"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Quản lý Hóa đơn</a></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=customer/index"><i class="fa-solid fa-users me-2"></i>Quản lý Khách hàng</a></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=admin/comment"><i class="fa-solid fa-comments me-2"></i>Quản lý Bình luận</a></li>
                                <li><a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=admin/voucher"><i class="fa-solid fa-ticket-simple me-2"></i>Quản lý Voucher</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <!-- Right Action Bar -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Shopping Cart Icon -->
                    <a href="/webbanhang/index.php?url=product/cart" class="text-white cart-icon-wrapper d-inline-flex align-items-center justify-content-center text-decoration-none">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php 
                            $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                            if ($cartCount > 0): 
                        ?>
                            <span class="badge rounded-pill cart-badge-neon"><?php echo (int)$cartCount; ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="divider-custom d-none d-lg-block"></div>
                    
                    <!-- Authentication State Verification -->
                    <?php if (class_exists('SessionHelper') && SessionHelper::isLoggedIn()): ?>
                        <div class="dropdown">
                            <a class="btn btn-outline-warning btn-sm dropdown-toggle px-3 py-2 rounded-pill fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-circle me-1"></i> Chào, <?php echo htmlspecialchars(SessionHelper::getUsername(), ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom shadow">
                                <li>
                                    <a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=account/profile">
                                        <i class="fa-solid fa-id-card me-2"></i>Hồ sơ cá nhân
                                    </a>
                                </li>
                                <!-- 🌟 BỔ SUNG LỊCH SỬ MUA HÀNG CHO KHÁCH HÀNG TẠI ĐÂY -->
                                <li>
                                    <a class="dropdown-item dropdown-item-custom" href="/webbanhang/index.php?url=product/orderHistory">
                                        <i class="fa-solid fa-clock-rotate-left me-2"></i>Lịch sử mua hàng
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider dropdown-divider-custom"></li>
                                <li>
                                    <a class="dropdown-item dropdown-item-custom text-danger" href="/webbanhang/index.php?url=account/logout">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="btn-group gap-2 align-items-center">
                            <a href="/webbanhang/index.php?url=account/login" class="btn btn-auth-outline text-decoration-none">Đăng nhập</a>
                            <a href="/webbanhang/index.php?url=account/register" class="btn btn-auth-gold text-decoration-none">Đăng ký</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Container Wrapper -->
    <div class="container pb-5" style="min-height: 75vh;">