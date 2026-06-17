<?php

if (file_exists('app/controllers/BaseAdminController.php')) {
    require_once('app/controllers/BaseAdminController.php');
}
require_once('app/config/database.php');
require_once('app/models/VoucherModel.php');
require_once('app/models/CommentModel.php');
require_once('app/models/ReviewModel.php');

class AdminController extends BaseAdminController
{
    private $db;
    private $voucherModel;
    private $commentModel;
    private $reviewModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // 🛡️ CHỐT CHẶN BẢO VỆ: Nếu không phải Admin (role != 1) thì đá về trang login
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        // Khởi tạo kết nối CSDL và nạp các Model vào hệ thống
        $this->db = (new Database())->getConnection();
        $this->voucherModel = new VoucherModel($this->db);
        $this->commentModel = new CommentModel($this->db);
        $this->reviewModel = new ReviewModel($this->db);
    }

    // =========================================================================
    // 📊 2.7 TỔNG QUAN TÌNH HÌNH KINH DOANH (DASHBOARD)
    // =========================================================================
    public function dashboard()
    {
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/dashboard.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi hệ thống: Không tìm thấy file giao diện Dashboard.");
        }
    }

    public function index()
    {
        $this->dashboard();
    }

    // =========================================================================
    // 🎫 2.11 PHÂN HỆ QUẢN LÝ VOUCHER (MÃ GIẢM GIÁ)
    // =========================================================================
    
    // Hiển thị danh sách tất cả Voucher
    public function voucher()
    {
        $vouchers = $this->voucherModel->getVouchers();
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/voucher/index.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi: Không tìm thấy file views/admin/voucher/index.php");
        }
    }

    // Hiển thị form thêm Voucher mới
    public function voucherAdd()
    {
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/voucher/add.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi: Không tìm thấy file views/admin/voucher/add.php");
        }
    }

    // Xử lý lưu Voucher mới vào database khi nhấn nút submit
    public function voucherSave()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $discount_percentage = $_POST['discount_percentage'] ?? 0;
            $expiry_date = $_POST['expiry_date'] ?? '';

            $result = $this->voucherModel->addVoucher($code, $discount_percentage, $expiry_date);

            if (is_array($result)) {
                $errors = $result; // Đẩy mảng lỗi ra ngoài màn hình nếu form nhập sai ràng buộc
                $viewPath = dirname(__DIR__, 2) . '/app/views/admin/voucher/add.php';
                if (file_exists($viewPath)) {
                    include $viewPath;
                } else {
                    die("Lỗi: Không tìm thấy file views/admin/voucher/add.php");
                }
            } else if ($result === true) {
                header('Location: /webbanhang/index.php?url=admin/voucher');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi thêm voucher mới.";
            }
        }
    }

    // Xóa Voucher theo ID
    public function voucherDelete($id)
    {
        if ($this->voucherModel->deleteVoucher($id)) {
            header('Location: /webbanhang/index.php?url=admin/voucher');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa voucher.";
        }
    }

    // =========================================================================
    // 💬 2.6 PHÂN HỆ QUẢN LÝ BÌNH LUẬN (COMMENT)
    // =========================================================================
    
    // Hiển thị toàn bộ danh sách bình luận của khách hàng đổ về
    public function comment()
    {
        $comments = $this->commentModel->getAllComments();
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/comment/index.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi: Không tìm thấy file views/admin/comment/index.php");
        }
    }

    // Xử lý khi Admin gõ nội dung phản hồi/trả lời bình luận của khách
    public function commentReply()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $reply_content = $_POST['reply_content'] ?? '';

            if ($this->commentModel->replyComment($id, $reply_content)) {
                header('Location: /webbanhang/index.php?url=admin/comment');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi phản hồi bình luận.";
            }
        }
    }

    // Xóa bình luận không phù hợp
    public function commentDelete($id)
    {
        if ($this->commentModel->deleteComment($id)) {
            header('Location: /webbanhang/index.php?url=admin/comment');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa bình luận.";
        }
    }

    // =========================================================================
    // ⭐ 2.5 PHÂN HỆ QUẢN LÝ ĐÁNH GIÁ (REVIEW SỐ SAO)
    // =========================================================================
    
    // Hiển thị danh sách đánh giá sao và nhận xét của khách hàng
    public function review()
    {
        $reviews = $this->reviewModel->getAllReviews();
        $viewPath = dirname(__DIR__, 2) . '/app/views/admin/review/index.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("Lỗi: Không tìm thấy file views/admin/review/index.php. Hãy chắc chắn bạn đã tạo thư mục 'review' bên trong views/admin/");
        }
    }

    // Xóa đánh giá tiêu cực hoặc vi phạm tiêu chuẩn của shop
    public function reviewDelete($id)
    {
        if ($this->reviewModel->deleteReview($id)) {
            header('Location: /webbanhang/index.php?url=admin/review');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa đánh giá.";
        }
    }
}