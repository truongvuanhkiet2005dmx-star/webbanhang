<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

class ProductApiController {
    private $db;
    private $productModel;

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
        $this->productModel = new ProductModel($this->db);
    }

    /**
     * Hàm điều phối chính (Endpoint) nhận tham số ID từ Router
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
                    "message" => "Phương thức HTTP '{$method}' không được hỗ trợ."
                ], JSON_UNESCAPED_UNICODE);
                break;
        }
    }

    private function getAll() {
        try {
            $products = $this->productModel->getProducts();
            http_response_code(200);
            echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function getOne($id) {
        try {
            $product = $this->productModel->getProductById($id);
            if ($product) {
                http_response_code(200);
                echo json_encode($product, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } else {
                http_response_code(404);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Không tìm thấy sản phẩm có ID: " . $id
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function create() {
        try {
            $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

            if (!empty($data['name']) && isset($data['price'])) {
                $name = $data['name'];
                $description = $data['description'] ?? '';
                $price = $data['price'];
                $category_id = $data['category_id'] ?? null;
                $image = $data['image'] ?? '';

                $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

                if ($result === true) {
                    http_response_code(201);
                    echo json_encode([
                        "status" => "success",
                        "message" => "Thêm sản phẩm mới qua API thành công!"
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    http_response_code(400);
                    echo json_encode([
                        "status" => "fail",
                        "errors" => $result
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Thông tin đầu vào không đầy đủ."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function update($id) {
        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => "fail", "message" => "Thiếu mã ID sản phẩm cần cập nhật."], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $data = json_decode(file_get_contents("php://input"), true);

            if (!empty($data['name']) && isset($data['price'])) {
                $name = $data['name'];
                $description = $data['description'] ?? '';
                $price = $data['price'];
                $category_id = $data['category_id'] ?? null;
                $image = $data['image'] ?? '';

                $result = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);

                if ($result === true) {
                    http_response_code(200);
                    echo json_encode([
                        "status" => "success",
                        "message" => "Cập nhật sản phẩm thành công!"
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    http_response_code(503);
                    echo json_encode([
                        "status" => "error",
                        "message" => "Không thể cập nhật sản phẩm."
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    "status" => "fail",
                    "message" => "Dữ liệu cập nhật thiếu thông tin bắt buộc."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function delete($id) {
        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => "fail", "message" => "Thiếu mã ID sản phẩm cần xóa."], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            if ($this->productModel->deleteProduct($id)) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "message" => "Xóa sản phẩm thành công khỏi hệ thống!"
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(503);
                echo json_encode([
                    "status" => "error",
                    "message" => "Không thể thực hiện xóa sản phẩm."
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Lỗi hệ thống: " . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}
?>