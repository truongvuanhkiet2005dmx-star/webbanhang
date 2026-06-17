<?php

require_once('app/config/database.php');
require_once('app/models/ReviewModel.php');

class ReviewController
{
    private $db;
    private $reviewModel;

    public function __construct()
    {
        // Phân hệ khách hàng (Client) công khai
        $this->db = (new Database())->getConnection();
        $this->reviewModel = new ReviewModel($this->db);
    }

    /**
     * 🌍 Khách hàng gửi đánh giá sao (1-5 sao) kèm nhận xét
     */
    public function add()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Chặn nếu khách chưa đăng nhập
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $order_id = $_POST['order_id'] ?? 0;
            $product_id = $_POST['product_id'] ?? 0;
            $user_id = $_SESSION['user']['id'];
            $rating = $_POST['rating'] ?? 5;
            $comment = $_POST['comment'] ?? '';

            $result = $this->reviewModel->addReview($order_id, $product_id, $user_id, $rating, $comment);

            if ($result === true) {
                // Thành công quay về trang lịch sử đơn hàng
                header('Location: /webbanhang/index.php?url=product/orderHistory');
                exit();
            } else {
                $_SESSION['review_error'] = is_array($result) ? implode('<br>', $result) : "Lỗi gửi đánh giá.";
                header('Location: /webbanhang/index.php?url=product/orderHistory');
                exit();
            }
        }
    }
}