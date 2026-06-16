<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

// Khai báo không gian tên sử dụng thư viện PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Nạp thư viện bằng đường dẫn tuyệt đối ROOT_PATH an toàn 100%
require_once ROOT_PATH . 'app/helpers/PHPMailer/Exception.php';
require_once ROOT_PATH . 'app/helpers/PHPMailer/PHPMailer.php';
require_once ROOT_PATH . 'app/helpers/PHPMailer/SMTP.php';

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function register(){
        include_once 'app/views/account/register.php';
    }

    public function login() {
        include_once 'app/views/account/login.php';
    }

    public function save(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? ''); 
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            $errors = [];
            if(empty($username)) $errors['username'] = "Vui lòng nhập tên tài khoản!";
            if(empty($email)) $errors['email'] = "Vui lòng nhập email!";
            if(empty($password)) $errors['password'] = "Vui lòng nhập mật khẩu!";
            
            $account = $this->accountModel->getAccountByUsername($username);
            if($account) $errors['account'] = "Tài khoản này đã có người sử dụng!";
            
            if(count($errors) > 0){
                include_once 'app/views/account/register.php';
            } else {
                $result = $this->accountModel->save($username, $email, $password);
                if($result){
                    header('Location: /webbanhang/index.php?url=account/login');
                    exit;
                }
            }
        }       
    }

    public function logout(){
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy(); 
        header('Location: /webbanhang/index.php?url=product');
        exit;
    }

    public function checkLogin(){
         if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors = [];

            $account = $this->accountModel->getAccountByUsername($username);
            if ($account && password_verify($password, $account->password)) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['user'] = ['id' => $account->id, 'username' => $account->username, 'email' => $account->email, 'role' => $account->role ?? 'user'];
                $_SESSION['username'] = $account->username;
                $_SESSION['role'] = $account->role ?? 'user'; 
                header('Location: /webbanhang/index.php?url=product');
                exit;
            } else {
                $errors['login'] = "Tài khoản hoặc mật khẩu không chính xác.";
                include_once 'app/views/account/login.php';
            }
        }
    }

    public function forgotpassword() {
        include_once 'app/views/account/forgot_password.php';
    }

    public function sendresetlink() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $user = $this->accountModel->getAccountByEmail($email);

            if (!$user) {
                $error = "Email này không tồn tại trên hệ thống!";
                include_once 'app/views/account/forgot_password.php';
                return;
            }

            $token = bin2hex(random_bytes(32));
            if (session_status() === PHP_SESSION_NONE) session_start();
            
            $_SESSION['reset_password_token'] = $token;
            $_SESSION['reset_password_email'] = $email;
            $_SESSION['reset_password_expires'] = time() + (15 * 60);

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->SMTPDebug  = 0; 
                $mail->Host       = 'smtp.ethereal.email';
                $mail->SMTPAuth   = true;
                $mail->Port       = 587;
                $mail->Username   = 'toney9@ethereal.email'; 
                $mail->Password   = '6yPRC74r739wVZNJET'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom('no-reply@webbanhang.com', 'WEBBANHANG STORE');
                $mail->addAddress($email);

                $resetLink = "http://localhost:8080/webbanhang/index.php?url=account/resetpassword&token=" . $token;
                
                $mail->isHTML(true);
                $mail->Subject = '[WEBBANHANG] Yêu cầu khôi phục mật khẩu tài khoản';
                $mail->Body = '
                <div style="background-color: #f4f6f9; padding: 30px; font-family: Arial, sans-serif;">
                    <div style="max-width: 500px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px;">
                        <h2 style="color: #198754; text-align: center;">WEBBANHANG</h2>
                        <p>Hệ thống nhận được yêu cầu đặt lại mật khẩu từ bạn. Nhấp vào liên kết bên dưới để thực hiện:</p>
                        <p style="text-align: center; margin: 30px 0;">
                            <a href="' . $resetLink . '" style="background-color: #198754; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Khôi phục mật khẩu</a>
                        </p>
                    </div>
                </div>';

                $mail->send();
                $success = "Đường link phục hồi mật khẩu đã được gửi thành công!";
            } catch (Exception $e) {
                $error = "Không thể gửi email. Lỗi: {$mail->ErrorInfo}";
            }
            include_once 'app/views/account/forgot_password.php';
        }
    }

    // =========================================================================
    // VẦN 1: LUỒNG QUÊN MẬT KHẨU (Nhấn link từ Email - Cần Token)
    // =========================================================================
    public function resetpassword() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $urlToken = $_GET['token'] ?? '';
        $sessionToken = $_SESSION['reset_password_token'] ?? '';
        $sessionEmail = $_SESSION['reset_password_email'] ?? '';
        $sessionExpires = $_SESSION['reset_password_expires'] ?? 0;

        if (empty($urlToken) || $urlToken !== $sessionToken || time() > $sessionExpires) {
            die("Đường link khôi phục không hợp lệ hoặc đã hết hạn Session!");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            if (strlen($newPassword) < 8) {
                $error = "Mật khẩu mới phải từ 8 ký tự trở lên!";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Mật khẩu xác nhận không khớp!";
            } else {
                $this->accountModel->updatePasswordWithoutToken($sessionEmail, $newPassword);
                unset($_SESSION['reset_password_token']);
                unset($_SESSION['reset_password_email']);
                unset($_SESSION['reset_password_expires']);
                header('Location: /webbanhang/index.php?url=account/login');
                exit;
            }
        }
        
        $is_direct_change = false; // Báo cho view biết đây là luồng email
        include_once 'app/views/account/reset_password.php';
    }

    // =========================================================================
    // VẦN 2: LUỒNG ĐỔI MẬT KHẨU TỪ PROFILE (Đang đăng nhập - KHÔNG cần Token)
    // =========================================================================
    public function changepassword() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit;
        }

        $sessionEmail = $_SESSION['user']['email'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            if (strlen($newPassword) < 8) {
                $error = "Mật khẩu mới phải từ 8 ký tự trở lên!";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Mật khẩu xác nhận không khớp!";
            } else {
                $this->accountModel->updatePasswordWithoutToken($sessionEmail, $newPassword);
                $_SESSION['success_profile'] = "Thay đổi mật khẩu thành công!";
                header('Location: /webbanhang/index.php?url=account/profile');
                exit;
            }
        }

        $is_direct_change = true; // Báo cho view biết đây là luồng Profile trực tiếp
        include_once 'app/views/account/reset_password.php';
    }

    // =========================================================================
    // CÁC HÀM XỬ LÝ PROFILE CÁ NHÂN TỰ NHẬP DỮ LIỆU
    // =========================================================================
    public function profile() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user'])) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit;
        }

        $email = $_SESSION['user']['email'];
        $user = $this->accountModel->getAccountByEmail($email);

        include_once 'app/views/account/profile.php';
    }

    public function updateprofile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) session_start();
            
            $email = $_SESSION['user']['email'];
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            $result = $this->accountModel->updateProfileInfo($email, $fullname, $phone, $address);
            
            if ($result) {
                $_SESSION['success_profile'] = "Cập nhật thông tin cá nhân thành công!";
            }
            
            header('Location: /webbanhang/index.php?url=account/profile');
            exit;
        }
    }
}