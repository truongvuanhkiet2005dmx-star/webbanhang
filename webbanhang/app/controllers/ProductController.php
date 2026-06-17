<?php

if (file_exists('app/controllers/BaseAdminController.php')) require_once('app/controllers/BaseAdminController.php');
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
// Bổ sung require hai model bình luận và đánh giá để sử dụng trong hàm show
require_once 'app/models/CommentModel.php';
require_once 'app/models/ReviewModel.php';

class ProductController extends BaseAdminController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);

        // 🛠️ AUTO-MIGRATION: Tự động cập nhật cơ sở dữ liệu nếu thiếu trường
        $this->autoMigrateDatabase();
    }

    /**
     * Tự động vá CSDL nếu bảng orders thiếu các cột ràng buộc khóa ngoại
     */
    private function autoMigrateDatabase()
    {
        try {
            $columnsNeeded = [
                'account_id' => "INT NULL",
                'total_amount' => "DECIMAL(10,2) DEFAULT 0",
                'shipping_address' => "TEXT NULL",
                'payment_method' => "VARCHAR(50) DEFAULT 'COD'",
                'status' => "VARCHAR(50) DEFAULT 'Pending'"
            ];

            foreach ($columnsNeeded as $col => $definition) {
                $stmt = $this->db->prepare("SHOW COLUMNS FROM orders LIKE :col");
                $stmt->execute([':col' => $col]);
                
                if ($stmt->rowCount() == 0) {
                    $this->db->exec("ALTER TABLE orders ADD COLUMN `$col` $definition");
                }
            }
        } catch (Exception $e) {
            // Tránh gián đoạn luồng tải dữ liệu ban đầu
        }
    }

    // =========================================================================
    // 🌍 PHÂN HỆ CLIENT: KHÁCH HÀNG (MỞ RỘNG TRUY CẬP)
    // =========================================================================

    /**
     * 🌍 Hàm hiển thị danh sách sản phẩm trang chủ của khách hàng (Client)
     * URL: index.php?url=product hoặc index.php?url=product/index
     */
    public function index()
    {
        // Lấy danh sách sản phẩm đề phòng trường hợp SSR Fallback (đọc trực tiếp bằng PHP khi JS chưa tải xong)
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    /**
     * 🌍 Hàm list sản phẩm của khách hàng (Client)
     * URL: index.php?url=product/list
     */
    public function list()
    {
        $this->index();
    }

    /**
     * 🌍 Hàm xem chi tiết sản phẩm và các bình luận, đánh giá sao liên quan
     */
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            // Khởi tạo các Model bổ trợ để bốc dữ liệu tương ứng của sản phẩm này
            $commentModel = new CommentModel($this->db);
            $reviewModel = new ReviewModel($this->db);

            // 1. Lấy toàn bộ danh sách bình luận thảo luận sản phẩm
            $comments = $commentModel->getCommentsByProductId($id);

            // 2. Lấy toàn bộ danh sách đánh giá sao từ khách mua hàng cũ
            $reviews = $reviewModel->getReviewsByProductId($id);

            // 3. Tính toán điểm đánh giá trung bình cộng và tổng lượt đánh giá
            $ratingInfo = $reviewModel->getAverageRating($id);
            $avgRating = isset($ratingInfo['rating']) ? $ratingInfo['rating'] : 0;
            $totalReviews = isset($ratingInfo['count']) ? $ratingInfo['count'] : 0;

            // Nạp giao diện hiển thị chi tiết sản phẩm
            include 'app/views/product/show.php';
        } else {
            echo "Không tìm thấy sản phẩm yêu cầu.";
        }
    }

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        $prodArr = (array)$product;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name'     => $prodArr['name'] ?? ($product->name ?? ''),
                'price'    => $prodArr['price'] ?? ($product->price ?? 0),
                'quantity' => 1,
                'image'    => $prodArr['image'] ?? ($product->image ?? '')
            ];
        }
        
        if (class_exists('SessionHelper')) {
            SessionHelper::setFlash('success', 'Đã thêm sản phẩm vào giỏ hàng!');
        }
        header('Location: /webbanhang/index.php?url=product/cart');
        exit();
    }

    public function cart()
    {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/product/cart.php';
    }

    public function checkout()
    {
        $user = null;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user'])) {
            $userId = $_SESSION['user']['id'];
            $query = "SELECT * FROM accounts WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);
        }
        
        include 'app/views/product/checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                echo "Giỏ hàng trống.";
                return;
            }

            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            if (isset($_SESSION['applied_voucher'])) {
                $discountPercent = $_SESSION['applied_voucher']['discount'];
                $discount = ($total * $discountPercent) / 100;
                $total = $total - $discount;
            }

            $userId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
            $paymentMethod = 'COD';

            $this->db->beginTransaction();
            try {
                $query = "INSERT INTO orders (account_id, total_amount, shipping_address, payment_method, status) 
                          VALUES (:account_id, :total_amount, :shipping_address, :payment_method, 'Pending')";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':account_id', $userId, PDO::PARAM_INT);
                $stmt->bindParam(':total_amount', $total);
                $stmt->bindParam(':shipping_address', $address);
                $stmt->bindParam(':payment_method', $paymentMethod);
                $stmt->execute();
                $order_id = $this->db->lastInsertId();

                $cart = $_SESSION['cart'];
                foreach ($cart as $product_id => $item) {
                    $query = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)";
                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);
                    $stmt->execute();
                }

                unset($_SESSION['applied_voucher']);
                unset($_SESSION['cart']);
                $this->db->commit();

                header('Location: /webbanhang/index.php?url=product/orderConfirmation');
                exit();
            } catch (Exception $e) {
                $this->db->rollBack();
                echo "Lỗi thanh toán: " . $e->getMessage();
            }
        }
    }

    public function updateCartQuantity()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $action = $_POST['action'] ?? null;

            if ($id && isset($_SESSION['cart'][$id])) {
                if ($action === 'increase') {
                    $_SESSION['cart'][$id]['quantity']++;
                } elseif ($action === 'decrease') {
                    $_SESSION['cart'][$id]['quantity']--;
                    if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                        unset($_SESSION['cart'][$id]);
                    }
                }
            }
            header('Location: /webbanhang/index.php?url=product/cart');
            exit();
        }
    }

    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /webbanhang/index.php?url=product/cart');
        exit();
    }
    
    public function orderConfirmation()
    {
        include 'app/views/product/orderConfirmation.php';
    }

    public function orderHistory()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        $user_id = $_SESSION['user']['id'];

        try {
            $query = "SELECT * FROM orders WHERE account_id = :account_id ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':account_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            $query = "SELECT * FROM orders ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        foreach ($orders as $order) {
            $queryDetails = "SELECT od.*, p.name, p.image 
                             FROM order_details od 
                             JOIN products p ON od.product_id = p.id 
                             WHERE od.order_id = :order_id";
            $stmtDetails = $this->db->prepare($queryDetails);
            $stmtDetails->bindParam(':order_id', $order->id, PDO::PARAM_INT);
            $stmtDetails->execute();
            $order->details = $stmtDetails->fetchAll(PDO::FETCH_OBJ);
        }

        include 'app/views/product/orderHistory.php';
    }


    // =========================================================================
    // 🛡️ PHÂN HỆ ADMIN: QUẢN TRỊ VIÊN (BẢO MẬT)
    // =========================================================================
    private function checkAdminAccess()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }
    }

    /**
     * 🛡️ Danh sách quản lý sản phẩm chuyên dụng của Admin
     * URL: index.php?url=product/adminIndex
     */
    public function adminIndex()
    {
        $this->checkAdminAccess();
        include_once 'app/views/admin/product/index.php';
    }

    public function add()
    {
        $this->checkAdminAccess();
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/admin/product/add.php';
    }

    public function save()
    {
        $this->checkAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = "";
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);
            
            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/admin/product/add.php';
            } else if ($result === true) {
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Thêm sản phẩm thành công!');
                }
                header('Location: /webbanhang/index.php?url=product/adminIndex');
                exit();
            }
        }
    }

    public function edit($id)
    {
        $this->checkAdminAccess();
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include_once 'app/views/admin/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    public function update()
    {
        $this->checkAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'] ?? '';
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            
            if (is_array($edit)) {
                $errors = $edit; 
                $product = $this->productModel->getProductById($id); 
                $categories = (new CategoryModel($this->db))->getCategories(); 
                include 'app/views/admin/product/edit.php';
                exit();
            } else if ($edit === true) {
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Cập nhật sản phẩm thành công!');
                }
                header('Location: /webbanhang/index.php?url=product/adminIndex');
                exit();
            }
        }
    }

    public function delete($id)
    {
        $this->checkAdminAccess();
        include_once 'app/views/admin/product/delete.php';
    }

    private function uploadImage($file)
    {
        $target_dir = "uploads/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Kích thước tệp quá lớn.");
        }

        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Lỗi tải ảnh lên.");
        }

        return $target_file;
    }
}
?>