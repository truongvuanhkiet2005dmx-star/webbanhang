<?php
// Require các file cấu hình và model cần thiết để hiển thị dữ liệu ra trang chủ
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class DefaultController
{
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct()
    {
        // Khởi động session an toàn để Navbar/Header nhận diện trạng thái tài khoản
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    // Trang chủ mặc định của Website
    public function index()
    {
        // Lấy danh sách sản phẩm và danh mục để sẵn sàng đổ ra Giao diện trang chủ
        $products = $this->productModel->getProducts();
        $categories = $this->categoryModel->getCategories();

        // Kiểm tra nếu có file trang chủ riêng (home.php) thì ưu tiên dùng, không thì fallback về list.php
        if (file_exists('app/views/home/index.php')) {
            include 'app/views/home/index.php';
        } else {
            include 'app/views/product/list.php'; 
        }
    }
}
?>