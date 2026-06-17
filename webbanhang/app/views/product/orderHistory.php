<?php

// Require lớp cha và các file cấu hình, model cần thiết
if (file_exists('app/controllers/BaseAdminController.php')) require_once('app/controllers/BaseAdminController.php');
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController extends BaseAdminController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        // 🔥 ĐÃ SỬA: Bỏ parent::__construct() tại đây để khách hàng truy cập được Trang chủ/Danh mục công khai
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // =========================================================================
    // 🌍 PHÂN HỆ CLIENT: CÔNG KHAI (MỌI ĐỐI TƯỢNG ĐỀU TRUY CẬP ĐƯỢC)
    // =========================================================================

    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    public function list()
    {
        $this->index();
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không thấy sản phẩm.";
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

            $this->db->beginTransaction();
            try {
                $query = "INSERT INTO orders (name, phone, address) VALUES (:name, :phone, :address)";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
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

                unset($_SESSION['cart']);
                $this->db->commit();

                header('Location: /webbanhang/index.php?url=product/orderConfirmation');
                exit();
            } catch (Exception $e) {
                $this->db->rollBack();
                echo "Đã xảy ra lỗi khi xử lý đơn hàng: " . $e->getMessage();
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
        $viewPath = dirname(__DIR__, 2) . '/app/views/product/orderConfirmation.php';
        include $viewPath;
    }

    // =========================================================================
    // 🌍 PHÂN HỆ KHÁCH HÀNG: LỊCH SỬ MUA HÀNG (MỤC 2.5)
    // =========================================================================
    public function orderHistory()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Chặn nếu khách chưa đăng nhập tài khoản
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        $user_id = $_SESSION['user']['id'];

        // Lấy danh sách các đơn hàng của khách hàng này đặt mua
        try {
            // Trường hợp 1: Database của bạn có trường user_id liên kết với bảng accounts
            $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            // Trường hợp 2 (Dự phòng): Nếu bảng orders chưa có trường user_id, load toàn bộ đơn hàng ra cho khách test giao diện thoải mái
            $query = "SELECT * FROM orders ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        // Với mỗi đơn hàng, bốc danh sách sản phẩm chi tiết ra để chuẩn bị cho khách hàng đánh giá sao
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

        $viewPath = dirname(__DIR__, 2) . '/app/views/product/orderHistory.php';
        include $viewPath;
    }

    // =========================================================================
    // 🛡️ PHÂN HỆ ADMIN: KHÓA RIÊNG BIỆT BẰNG CHECK QUYỀN TRỰC TIẾP
    // =========================================================================
    // 🛡️ PHÂN HỆ ADMIN: ĐƯỢC BẢO VỆ RIÊNG BIỆT BẰNG CHỐT CHẶN TỰ CHẾ
    // =========================================================================

    private function checkAdminAccess()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }
    }

    public function add()
    {
        $this->checkAdminAccess(); // Chốt chặn bảo vệ
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/admin/product/add.php';
    }

    public function save()
    {
        $this->checkAdminAccess(); // Chốt chặn bảo vệ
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
                    SessionHelper::setFlash('success', 'Thêm sản phẩm mới thành công!');
                }
                header('Location: /webbanhang/index.php?url=product');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi thêm sản phẩm.";
            }
        }
    }

    public function edit($id)
    {
        $this->checkAdminAccess(); // Chốt chặn bảo vệ
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/admin/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        $this->checkAdminAccess(); // Chốt chặn bảo vệ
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
                    SessionHelper::setFlash('success', 'Cập nhật thông tin sản phẩm thành công!');
                }
                header('Location: /webbanhang/index.php?url=product');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    public function delete($id)
    {
        $this->checkAdminAccess(); // Chốt chặn bảo vệ
        if ($this->productModel->deleteProduct($id)) {
            if (class_exists('SessionHelper')) {
                SessionHelper::setFlash('success', 'Xóa sản phẩm thành công!');
            }
            header('Location: /webbanhang/index.php?url=product');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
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
            throw new Exception("File không phải là hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn.");
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.");
        }

        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }

        return $target_file;
    }
}