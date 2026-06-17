<?php

require_once('app/config/database.php');
require_once('app/models/VoucherModel.php');

class VoucherController
{
    private $db;
    private $voucherModel;

    public function __construct()
    {
        // Phân hệ khách hàng (Client) công khai
        $this->db = (new Database())->getConnection();
        $this->voucherModel = new VoucherModel($this->db);
    }

    /**
     * 🌍 Khách hàng điền mã giảm giá tại trang Checkout thanh toán
     */
    public function apply()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['voucher_code'] ?? '';
            $voucher = $this->voucherModel->checkValidVoucher($code);

            if ($voucher) {
                // Lưu thông tin voucher vào session để trang checkout trừ bớt tiền tổng hóa đơn
                $_SESSION['applied_voucher'] = [
                    'code' => $voucher->code,
                    'discount' => $voucher->discount_percentage
                ];
                $_SESSION['voucher_success'] = "Áp dụng mã giảm giá thành công! Giảm " . $voucher->discount_percentage . "%";
            } else {
                // Xóa voucher cũ nếu áp dụng mã mới bị sai
                unset($_SESSION['applied_voucher']);
                $_SESSION['voucher_error'] = "Mã giảm giá không chính xác hoặc đã hết hạn!";
            }
            header('Location: /webbanhang/index.php?url=product/checkout');
            exit();
        }
    }
}