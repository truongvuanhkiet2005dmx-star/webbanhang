<?php
// Require các file cấu hình và model cần thiết
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // 1. Hiển thị danh sách danh mục (Action: list)
    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    // 2. Xem chi tiết danh mục (Action: show)
    public function show($id)
    {
        $id = intval($id);
        $category = $this->categoryModel->getCategoryById($id);
        
        if ($category) {
            include 'app/views/category/show.php';
        } else {
            echo "Không tìm thấy danh mục có ID: " . $id;
        }
    }

    // 3. Render giao diện thêm danh mục (Action: add)
    public function add()
    {
        include_once 'app/views/category/add.php';
    }

    // 4. XỬ LÝ LƯU DANH MỤC MỚI (Action: save)
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            $result = $this->categoryModel->addCategory($name, $description);

            if (is_array($result)) {
                $errors = $result; 
                include 'app/views/category/add.php';
                exit();
            } else if ($result === true) {
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Thêm danh mục mới thành công!');
                }
                header('Location: /webbanhang/index.php?url=category/list');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi thêm danh mục.";
            }
        }
    }

    // 5. Render giao diện chỉnh sửa danh mục (Action: edit)
    public function edit($id)
    {
        $id = intval($id);
        $category = $this->categoryModel->getCategoryById($id);
        
        if ($category) {
            include 'app/views/category/edit.php';
        } else {
            echo "Không tìm thấy danh mục.";
        }
    }

    // 6. XỬ LÝ CẬP NHẬT THÔNG TIN (Action: update) - ĐÃ SỬA LỖI LOGIC KHÔNG LƯU
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            // Gọi hàm cập nhật từ Model (Bản có trả về mảng lỗi nếu dữ liệu trống)
            $edit = $this->categoryModel->updateCategory($id, $name, $description);

            if (is_array($edit)) {
                // Nếu có lỗi validation: Trả ngược mảng lỗi ra Form và giữ nguyên trang sửa
                $errors = $edit; 
                $category = $this->categoryModel->getCategoryById($id); // Lấy lại thông tin cũ để đổ vào form
                include 'app/views/category/edit.php';
                exit();
            } else if ($edit === true) {
                // Nếu lưu thành công: Bắn thông báo SweetAlert2 và quay về danh sách
                if (class_exists('SessionHelper')) {
                    SessionHelper::setFlash('success', 'Cập nhật danh mục thành công rồi nhé!');
                }
                header('Location: /webbanhang/index.php?url=category/list');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi cập nhật danh mục.";
            }
        }
    }

    // 7. Xóa danh mục (Action: delete)
    public function delete($id)
    {
        $id = intval($id);
        if ($this->categoryModel->deleteCategory($id)) {
            if (class_exists('SessionHelper')) {
                SessionHelper::setFlash('success', 'Xóa vùng dữ liệu danh mục thành công!');
            }
            header('Location: /webbanhang/index.php?url=category/list');
            exit();
        } else {
            echo "Không thể xóa danh mục này (Có thể đang dính khóa ngoại với bảng sản phẩm).";
        }
    }
}
?>