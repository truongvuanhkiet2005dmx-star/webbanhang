<?php
require_once 'app/config/database.php';

class CategoryApiController {
    private $db;
    // ĐÃ SỬA: Đổi từ 'category' sang đúng tên bảng 'categories' (số nhiều) trong database my_store
    private $table_name = "categories"; 

    public function __construct() {
        // Thiết lập các Header CORS để cho phép gọi API an toàn từ mọi nguồn và định dạng JSON
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Max-Age: 3600");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

        // Xử lý yêu cầu preflight OPTIONS để tránh lỗi CORS khi chạy trên trình duyệt
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit();
        }

        $this->db = (new Database())->getConnection();
    }

    /**
     * 🚀 ĐIỀU PHỐI ENDPOINTS CHÍNH THEO HTTP METHOD
     */
    public function index($id = null) {
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                if ($id !== null && $id !== '') {
                    $this->getOne(intval($id));
                } else {
                    $this->getAll();
                }
                break;
            case 'POST':
                $this->create();
                break;
            case 'PUT':
                $this->update(intval($id));
                break;
            case 'DELETE':
                $this->delete(intval($id));
                break;
            default:
                http_response_code(405);
                echo json_encode([
                    "status" => "error",
                    "message" => "Phương thức HTTP '{$method}' không được hỗ trợ cho endpoint này."
                ]);
                break;
        }
    }

    /**
     * 1. GET API: Lấy toàn bộ danh sách danh mục hiện có
     */
    private function getAll() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);
            echo json_encode($categories, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống CSDL không thể tải danh mục: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * 2. GET API: Lấy chi tiết 1 danh mục cụ thể theo ID
     */
    private function getOne($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $category = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($category) {
                http_response_code(200);
                echo json_encode($category, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } else {
                http_response_code(404);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Không tìm thấy danh mục yêu cầu với ID: " . $id
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống CSDL: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * 3. POST API: Thêm một danh mục mới
     */
    private function create() {
        try {
            $data = $this->getRequestsData();

            if (!empty($data['name'])) {
                $query = "INSERT INTO " . $this->table_name . " (name) VALUES (:name)";
                $stmt = $this->db->prepare($query);

                $name = htmlspecialchars(strip_tags(trim($data['name'])));
                $stmt->bindParam(':name', $name);

                if ($stmt->execute()) {
                    http_response_code(201);
                    echo json_encode([
                        "status" => "success",
                        "message" => "Thêm danh mục sản phẩm mới thành công!",
                        "data" => [
                            "id" => $this->db->lastInsertId(),
                            "name" => $name
                        ]
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    http_response_code(503);
                    echo json_encode([
                        "status" => "error",
                        "message" => "Không thể thêm danh mục tại thời điểm này."
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Dữ liệu không hợp lệ. Tên danh mục không được để trống."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống CSDL: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * 4. PUT API: Cập nhật thông tin danh mục theo ID
     */
    private function update($id) {
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "status" => "fail",
                "message" => "Yêu cầu thiếu mã ID danh mục cần cập nhật."
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $data = $this->getRequestsData();

            if (!empty($data['name'])) {
                $query = "UPDATE " . $this->table_name . " SET name = :name WHERE id = :id";
                $stmt = $this->db->prepare($query);

                $name = htmlspecialchars(strip_tags(trim($data['name'])));

                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    http_response_code(200);
                    echo json_encode([
                        "status" => "success",
                        "message" => "Cập nhật danh mục thành công!",
                        "data" => [
                            "id" => $id,
                            "name" => $name
                        ]
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    http_response_code(503);
                    echo json_encode([
                        "status" => "error",
                        "message" => "Không thể thực hiện cập nhật danh mục."
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Dữ liệu không hợp lệ. Tên danh mục không được để trống."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống CSDL: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * 5. DELETE API: Xóa bỏ một danh mục sản phẩm theo ID
     */
    private function delete($id) {
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "status" => "fail",
                "message" => "Yêu cầu thiếu mã ID danh mục cần xóa bỏ."
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Xóa danh mục thành công khỏi hệ thống!"
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(503);
                echo json_encode([
                    "status" => "error",
                    "message" => "Không thể thực hiện xóa danh mục này."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống CSDL: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * 🛠️ Hàm bổ trợ: Tự động phân tách và xử lý dữ liệu đầu vào
     */
    private function getRequestsData() {
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data === null) {
            $data = $_POST;
        }
        return $data;
    }
}
?>