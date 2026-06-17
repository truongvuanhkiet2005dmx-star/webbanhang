<?php
// Require lớp cha bảo mật và các file cấu hình, model cần thiết
require_once('app/controllers/BaseAdminController.php');
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

// Kế thừa BaseAdminController để tự động kích hoạt chốt chặn bảo mật (role === 1)
class CategoryController extends BaseAdminController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        // Gọi hàm khởi tạo của lớp cha để thực thi check Session quyền Admin
        parent::__construct();
        
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // 1. Hiển thị danh sách danh mục (Action: list)
    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
        include 'app/views/admin/category/list.php';
    }

    // 2. Xem chi tiết danh mục (Action: show)
    public function show($id)
    {
        $id = intval($id);
        $category = $this->categoryModel->getCategoryById($id);
        
        if ($category) {
            // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
            include 'app/views/admin/category/show.php';
        } else {
            echo "Không tìm thấy danh mục có ID: " . $id;
        }
    }

    // 3. Render giao diện thêm danh mục (Action: add)
    public function add()
    {
        // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
        include_once 'app/views/admin/category/add.php';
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
                // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
                include 'app/views/admin/category/add.php';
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
            // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
            include 'app/views/admin/category/edit.php';
        } else {
            echo "Không tìm thấy danh mục.";
        }
    }

    // 6. XỬ LÝ CẬP NHẬT THÔNG TIN (Action: update)
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            $edit = $this->categoryModel->updateCategory($id, $name, $description);

            if (is_array($edit)) {
                $errors = $edit; 
                $category = $this->categoryModel->getCategoryById($id); 
                // ĐÃ CHỈNH ĐƯỜNG DẪN: Trỏ vào đúng thư mục admin
                include 'app/views/admin/category/edit.php';
                exit();
            } else if ($edit === true) {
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