<?php
// 1. Khởi động session toàn cục
session_start();

// Định nghĩa đường dẫn gốc tuyệt đối của dự án
define('ROOT_PATH', dirname(__FILE__) . '/');

/**
 * TỰ ĐỘNG TRANG TRÍ: Cơ chế Autoload thông minh
 * Tự động require file khi gọi Class (Models / Helpers) mà không cần viết thủ công
 */
spl_autoload_register(function ($className) {
    // Danh sách các thư mục hệ thống muốn tự động quét file
    $dirs = [
        ROOT_PATH . 'app/models/',
        ROOT_PATH . 'app/helpers/'
    ];

    foreach ($dirs as $dir) {
        $filePath = $dir . $className . '.php';
        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});

// 2. Tách và xử lý URL từ tham số query string (?url=...)
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Xác định tên Controller (Ví dụ: product -> ProductController)
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';

// Xác định tên Action (Mặc định là 'index')
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// 3. Kiểm tra sự tồn tại của file Controller trước khi nhúng
$controllerPath = ROOT_PATH . 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerPath)) {
    http_response_code(404);
    die("Lỗi: Không tìm thấy Controller [$controllerName]");
}

require_once $controllerPath;

// 4. Kiểm tra xem Class Controller có tồn tại thực tế không
if (!class_exists($controllerName)) {
    http_response_code(404);
    die("Lỗi: Lớp [$controllerName] chưa được định nghĩa.");
}

$controller = new $controllerName();

// 5. Kiểm tra Action (Hành động / Hàm) có trong Controller không
if (!method_exists($controller, $action)) {
    http_response_code(404);
    die("Lỗi: Không tìm thấy Action [$action] trong Controller [$controllerName]");
}

// 6. Thực thi ứng dụng và truyền các tham số phía sau URL (nếu có)
$params = array_slice($url, 2);
call_user_func_array([$controller, $action], $params);