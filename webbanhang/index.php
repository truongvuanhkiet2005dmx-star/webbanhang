<?php
// Định nghĩa đường dẫn gốc nếu chưa có
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__ . '/');
}

// Tự động khởi động Session cho toàn hệ thống
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nạp Helper nếu có để quản lý đăng nhập
if (file_exists('app/helpers/SessionHelper.php')) {
    require_once 'app/helpers/SessionHelper.php';
}

// 1. Lấy tham số url từ trình duyệt (Mặc định nếu trống sẽ là 'product')
$url = isset($_GET['url']) ? $_GET['url'] : 'product';
$urlSegments = explode('/', rtrim($url, '/'));

// 2. Xác định tên Controller (Ví dụ: product -> ProductController)
$controllerName = ucfirst($urlSegments[0]) . 'Controller';

// 3. Xác định tên hàm xử lý (Action)
// Nếu url là 'product' -> hàm mặc định là 'index'
// Nếu url là 'category/list' -> đoạn sau là 'list', suy ra hàm xử lý là 'list'
$actionName = isset($urlSegments[1]) ? $urlSegments[1] : 'index';

// 4. Đường dẫn tìm đến file Controller viết thường
$controllerFile = "app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controllerObject = new $controllerName();
        
        // Kiểm tra xem hàm (action) đó có tồn tại trong Controller không
        if (method_exists($controllerObject, $actionName)) {
            // Lấy các tham số còn lại phía sau URL (nếu có) truyền vào hàm
            $params = array_slice($urlSegments, 2);
            call_user_func_array([$controllerObject, $actionName], $params);
        } else {
            // BẪY LỖI 1: Nếu trong Controller thiếu hàm
            die("Lỗi hệ thống: Trong lớp <b>{$controllerName}</b> không tìm thấy hàm nào tên là <b>{$actionName}()</b>. Hãy vào file app/controllers/{$controllerName}.php để kiểm tra lại tên hàm.");
        }
    } else {
        die("Lỗi hệ thống: Không tìm thấy lớp (class) <b>{$controllerName}</b> trong file.");
    }
} else {
    // BẪY LỖI 2: Nếu sai đường dẫn file
    die("Lỗi hệ thống: Không tìm thấy file Controller tại đường dẫn: <b>{$controllerFile}</b>");
}