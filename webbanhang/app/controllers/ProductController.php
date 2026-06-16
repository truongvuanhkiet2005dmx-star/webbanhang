<?php

// Require SessionHelper và các file cấu hình, model cần thiết
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    /**
     * SỬA LỖI ĐỊNH TUYẾN 404: 
     * Hàm list() sẽ ánh xạ trực tiếp và xử lý yêu cầu khi người dùng 
     * truy cập đường dẫn /webbanhang/index.php?url=product/list
     */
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

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    public function save()
    {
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
                include 'app/views/product/add.php';
            } else if ($result === true) {
                // ĐÃ BỔ SUNG: Bắn thông báo chúc mừng ra màn hình bento
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Thêm sản phẩm công nghệ mới thành công!');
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
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    // 🏆 XỬ LÝ CẬP NHẬT THÔNG TIN: ĐÃ FIX LỖI NHẬN DIỆN MẢNG ĐỂ LƯU DATA SUCCESS
    public function update()
    {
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

            // Gọi hàm xử lý từ ProductModel
            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            
            if (is_array($edit)) {
                // Nếu dính mảng lỗi validation: Trả ngược lỗi ra form Sửa và giữ nguyên trang
                $errors = $edit; 
                $product = $this->productModel->getProductById($id); 
                $categories = (new CategoryModel($this->db))->getCategories(); 
                include 'app/views/product/edit.php';
                exit();
            } else if ($edit === true) {
                // ĐÃ SỬA: Lưu thành công -> Thiết lập Flash Message và quay về bento grid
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
        if ($this->productModel->deleteProduct($id)) {
            if (class_exists('SessionHelper')) {
                SessionHelper::setFlash('success', 'Xóa cấu trúc sản phẩm thành công!');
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
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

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
        include 'app/views/product/orderConfirmation.php';
    }
    // Hàm hiển thị giao diện đổi mật khẩu từ trang Profile
    public function changepassword() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Nếu chưa đăng nhập thì bắt quay về trang login
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            // Lấy thông tin user hiện tại để kiểm tra mật khẩu cũ
            $email = $_SESSION['user']['email'];
            $user = $this->accountModel->getAccountByEmail($email);

            if (!password_verify($oldPassword, $user->password)) {
                $error = "Mật khẩu cũ không chính xác!";
            } elseif (strlen($newPassword) < 8) {
                $error = "Mật khẩu mới phải từ 8 ký tự trở lên!";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Mật khẩu xác nhận không khớp!";
            } else {
                // Đổi mật khẩu thành công
                $this->accountModel->updatePasswordWithoutToken($email, $newPassword);
                $_SESSION['success_profile'] = "Thay đổi mật khẩu thành công!";
                header('Location: /webbanhang/index.php?url=account/profile');
                exit;
            }
        }
        
        // Bạn có thể tạo file view riêng hoặc dùng chung giao diện reset_password.php cũ
        // Ở đây tui hướng dẫn gọi file reset_password.php có sẵn của bạn cho nhanh nhé
        include_once 'app/views/account/reset_password.php';
    }
}