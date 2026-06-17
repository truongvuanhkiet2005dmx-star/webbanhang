<?php 
// Khởi động session dự phòng nếu hệ thống chưa tự bật
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra nếu giỏ hàng trống thì quay về trang sản phẩm mua sắm công khai
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: /webbanhang/index.php?url=product');
    exit();
}

// Nhúng Header chung của Website để có thanh Menu
include 'app/views/shares/header.php'; 

// Lấy thông tin user từ session (nếu có đăng nhập)
$sessionUser = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán Đơn Hàng - WEBBANHANG STORE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .checkout-container { width: 85%; max-width: 1100px; margin: 40px auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .row { display: flex; justify-content: space-between; flex-wrap: wrap; }
        .col-6 { width: 48%; min-width: 340px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #495057; font-size: 14px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        .form-control:focus { border-color: #28a745; outline: none; box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25); }
        .table-cart { width: 100%; border-collapse: collapse; margin-bottom: 15px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.04); border-radius: 8px; overflow: hidden; }
        .table-cart th, .table-cart td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #dee2e6; }
        .table-cart th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
        .btn-checkout { background-color: #28a745; color: white; padding: 14px 20px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; transition: background-color 0.2s; }
        .btn-checkout:hover { background-color: #218838; }
        .total-box { font-size: 20px; font-weight: bold; margin-top: 15px; text-align: right; color: #dc3545; padding-right: 10px; }
        .checkout-title { color: #212529; font-weight: 700; margin-bottom: 5px; }
    </style>
</head>
<body class="bg-light">

<div class="container checkout-container bg-white p-4 rounded-3 shadow-sm mt-5 mb-5">
    <h2 class="checkout-title"><i class="fas fa-shopping-bag text-success me-2"></i>Tiến Hành Thanh Toán</h2>
    <p class="text-muted small">Vui lòng điền thông tin giao hàng chi tiết để hoàn tất quy trình mua sắm</p>
    <hr class="mb-4">

    <form action="/webbanhang/index.php?url=order/checkout" method="POST">
        <div class="row">
            
            <div class="col-6">
                <h4 class="mb-3 text-secondary fw-bold">Thông Tự Nhận Hàng</h4>
                
                <div class="form-group">
                    <label for="name">Họ và tên người nhận *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           placeholder="Nhập họ và tên người nhận hàng"
                           value="<?php echo isset($sessionUser['username']) ? htmlspecialchars($sessionUser['username']) : ''; ?>" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="phone">Số điện thoại liên hệ *</label>
                    <input type="text" id="phone" name="phone" class="form-control" 
                           placeholder="Ví dụ: 0912345678" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="address">Địa chỉ giao hàng thực tế *</label>
                    <textarea id="address" name="address" class="form-control" rows="3" 
                              placeholder="Nhập cụ thể số nhà, tên đường, phường/xã, quận/huyện..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="payment_method">Phương thức thanh toán *</label>
                    <select id="payment_method" name="payment_method" class="form-control" required>
                        <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                        <option value="Credit Card">Thanh toán điện tử / Thẻ tín dụng</option>
                    </select>
                </div>
            </div>

            <div class="col-6">
                <h4 class="mb-3 text-secondary fw-bold">Đơn Hàng Của Bạn</h4>
                <table class="table-cart">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-end">Giá</th>
                            <th class="text-center">SL</th>
                            <th class="text-end">Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalAmount = 0;
                        foreach ($_SESSION['cart'] as $productId => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $totalAmount += $subtotal;
                        ?>
                        <tr>
                            <td class="fw-bold text-dark" style="font-size: 14px;"><?php echo htmlspecialchars($item['name']); ?></td>
                            <td class="text-end" style="font-size: 14px;"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td class="text-center bg-light text-dark fw-bold" style="font-size: 14px;"><?php echo (int)$item['quantity']; ?></td>
                            <td class="text-end fw-bold text-secondary" style="font-size: 14px;"><?php echo number_format($subtotal, 0, ',', '.'); ?> đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total-box mb-3">
                    Tổng giá trị: <?php echo number_format($totalAmount, 0, ',', '.'); ?> đ
                </div>
                
                <p style="font-style: italic; font-size: 13px; color: #721c24; margin-top: 15px; background-color: #fff3cd; padding: 10px; border-radius: 6px; border: 1px solid #ffeeba;">
                    <i class="fas fa-exclamation-triangle me-1"></i> Vui lòng kiểm tra kỹ số điện thoại và địa chỉ nhận hàng trước khi nhấn nút Xác nhận.
                </p>

                <button type="submit" class="btn-checkout mt-2 shadow-sm">XÁC NHẬN ĐẶT HÀNG</button>
            </div>

        </div>
    </form>
</div>

</body>
</html>

<?php 
// Nhúng Footer chung để khép kín tệp tin giao diện công khai
include 'app/views/shares/footer.php'; 
?>