<?php
// Kiểm tra nếu giỏ hàng trống thì quay về trang sản phẩm
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: /product');
    exit();
}

// Lấy thông tin user từ session để tự động điền vào form đặt hàng
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán Đơn Hàng - My Store</title>
    <style>
        .checkout-container { width: 80%; margin: 30px auto; font-family: Arial, sans-serif; }
        .row { display: flex; justify-content: space-between; }
        .col-6 { width: 48%; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .table-cart { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table-cart th, .table-cart td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table-cart th { background-color: #f4f4f4; }
        .btn-checkout { background-color: #28a745; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-checkout:hover { background-color: #218838; }
        .total-box { font-size: 18px; font-weight: bold; margin-top: 10px; text-align: right; color: #d9534f; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2><i class="fa fa-shopping-cart"></i> Tiến Hành Thanh Toán</h2>
    <hr>

    <form action="/order/checkout" method="POST">
        <div class="row">
            
            <div class="col-6">
                <h3>Thông Tin Nhận Hàng</h3>
                
                <div class="form-group">
                    <label for="name">Họ và tên người nhận *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo isset($user['name']) ? htmlspecialchars($user['name']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Số điện thoại *</label>
                    <input type="text" id="phone" name="phone" class="form-control" 
                           value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Địa chỉ giao hàng *</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required><?php echo isset($user['address']) ? htmlspecialchars($user['address']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="payment_method">Phương thức thanh toán *</label>
                    <select id="payment_method" name="payment_method" class="form-control" required>
                        <option value="Thu hộ (COD)">Thu hộ (COD)</option>
                        <option value="Thẻ tín dụng">Thanh toán qua thẻ tín dụng</option>
                    </select>
                </div>
            </div>

            <div class="col-6">
                <h3>Đơn Hàng Của Bạn</h3>
                <table class="table-cart">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>SL</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalAmount = 0;
                        foreach ($_SESSION['cart'] as $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $totalAmount += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($subtotal, 0, ',', '.'); ?> đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total-box">
                    Tổng cộng: <?php echo number_format($totalAmount, 0, ',', '.'); ?> đ
                </div>
                
                <p style="font-style: italic; font-size: 13px; color: #666; margin-top: 15px;">
                    * Vui lòng kiểm tra kỹ thông tin trước khi nhấn nút Xác nhận đặt hàng.
                </p>

                <button type="submit" class="btn-checkout">XÁC NHẬN ĐẶT HÀNG</button>
            </div>

        </div>
    </form>
</div>

</body>
</html>