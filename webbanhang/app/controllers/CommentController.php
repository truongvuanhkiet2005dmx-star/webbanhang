<?php

require_once('app/config/database.php');
require_once('app/models/CommentModel.php');

class CommentController
{
    private $db;
    private $commentModel;

    public function __construct()
    {
        // Phân hệ khách hàng (Client) công khai, không chặn đăng nhập ở __construct
        $this->db = (new Database())->getConnection();
        $this->commentModel = new CommentModel($this->db);
    }

    /**
     * 🌍 Khách hàng gửi bình luận mới tại trang chi tiết sản phẩm
     */
    public function add()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Chặn nếu khách chưa đăng nhập tài khoản
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_id = $_POST['product_id'] ?? 0;
            $user_id = $_SESSION['user']['id']; // Lấy ID tài khoản từ Session đăng nhập
            $content = $_POST['content'] ?? '';

            $result = $this->commentModel->addComment($product_id, $user_id, $content);

            if ($result === true) {
                // Thành công thì load lại trang chi tiết sản phẩm đó
                header("Location: /webbanhang/index.php?url=product/show/" . $product_id);
                exit();
            } else {
                $_SESSION['comment_error'] = is_array($result) ? implode('<br>', $result) : "Lỗi gửi bình luận.";
                header("Location: /webbanhang/index.php?url=product/show/" . $product_id);
                exit();
            }
        }
    }
}