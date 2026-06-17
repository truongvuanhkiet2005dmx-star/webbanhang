<?php

require_once('app/config/database.php');

class CustomerController
{
    private $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 🛡️ CHỐT CHẶN BẢO VỆ: Chỉ có Admin (role == 1) mới được vào trang quản lý khách hàng
        if (!isset($_SESSION['role']) || (int)$_SESSION['role'] !== 1) {
            header('Location: /webbanhang/index.php?url=account/login');
            exit();
        }

        $this->db = (new Database())->getConnection();
    }

    /**
     * 🛡️ Hiển thị toàn bộ danh sách tài khoản trong hệ thống
     */
    public function index()
    {
        try {
            // Lấy toàn bộ tài khoản accounts, xếp tài khoản mới tạo lên đầu
            $query = "SELECT * FROM accounts ORDER BY id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $customers = $stmt->fetchAll(PDO::FETCH_OBJ);

            $viewPath = dirname(__DIR__, 2) . '/app/views/admin/customer/index.php';
            if (file_exists($viewPath)) {
                include $viewPath;
            } else {
                die("Lỗi hệ thống: Không tìm thấy file giao diện views/admin/customer/index.php");
            }
        } catch (Exception $e) {
            echo "Lỗi truy vấn dữ liệu: " . $e->getMessage();
        }
    }

    /**
     * 🛡️ Chuyển đổi trạng thái tài khoản (Khóa / Mở khóa hoạt động)
     */
    public function toggleStatus($id)
    {
        try {
            $id = intval($id);
            
            // Không cho phép Admin tự khóa chính mình
            if ($id === (int)$_SESSION['user']['id']) {
                header('Location: /webbanhang/index.php?url=customer/index');
                exit();
            }

            // Lấy trạng thái hiện tại của tài khoản
            $query = "SELECT status FROM accounts WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user) {
                // Đảo ngược trạng thái (Nếu 1 -> 0, nếu 0 -> 1)
                $newStatus = ((int)$user->status === 1) ? 0 : 1;

                $updateQuery = "UPDATE accounts SET status = :status WHERE id = :id";
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->bindParam(':status', $newStatus, PDO::PARAM_INT);
                $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
                $updateStmt->execute();
            }

            header('Location: /webbanhang/index.php?url=customer/index');
            exit();
        } catch (Exception $e) {
            echo "Lỗi xử lý khóa tài khoản: " . $e->getMessage();
        }
    }

    /**
     * 🛡️ Thay đổi quyền hạn (Đổi từ Khách thường lên Admin và ngược lại)
     */
    public function toggleRole($id)
    {
        try {
            $id = intval($id);

            // Không cho phép Admin tự giáng chức chính mình về khách thường
            if ($id === (int)$_SESSION['user']['id']) {
                header('Location: /webbanhang/index.php?url=customer/index');
                exit();
            }

            // Lấy chức vụ hiện tại
            $query = "SELECT role FROM accounts WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user) {
                // Đảo ngược quyền hạn (Nếu 1 (Admin) -> 0 (Khách), nếu 0 -> 1)
                $newRole = ((int)$user->role === 1) ? 0 : 1;

                $updateQuery = "UPDATE accounts SET role = :role WHERE id = :id";
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->bindParam(':role', $newRole, PDO::PARAM_INT);
                $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
                $updateStmt->execute();
            }

            header('Location: /webbanhang/index.php?url=customer/index');
            exit();
        } catch (Exception $e) {
            echo "Lỗi xử lý phân quyền tài khoản: " . $e->getMessage();
        }
    }
}