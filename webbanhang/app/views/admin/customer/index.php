<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container-fluid my-5 text-white" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning"><i class="fa-solid fa-users me-2"></i>QUẢN LÝ TÀI KHOẢN KHÁCH HÀNG</h2>
        <span class="badge bg-secondary p-2">Mục 2.2 Quản trị hệ thống</span>
    </div>

    <div class="table-responsive bg-dark border border-secondary rounded p-3">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 5%">ID</th>
                    <th style="width: 15%">Tên tài khoản</th>
                    <th style="width: 15%">Họ và tên</th>
                    <th style="width: 20%">Email</th>
                    <th style="width: 12%">Số điện thoại</th>
                    <th style="width: 10%" class="text-center">Chức vụ</th>
                    <th style="width: 10%" class="text-center">Trạng thái</th>
                    <th style="width: 13%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $user): ?>
                        <tr>
                            <td><?php echo $user->id; ?></td>
                            <td><strong class="text-info"><?php echo htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td><?php echo htmlspecialchars($user->fullname ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="text-white-50"><?php echo htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><?php echo htmlspecialchars($user->phone ?? '---', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-center">
                                <?php if ((int)$user->role === 1): ?>
                                    <span class="badge bg-danger text-white"><i class="fa-solid fa-user-shield me-1"></i> Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary text-white-50">Khách hàng</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (isset($user->status) && (int)$user->status === 0): ?>
                                    <span class="badge bg-danger bg-opacity-25 border border-danger text-danger"><i class="fa-solid fa-lock me-1"></i> Đang khóa</span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-25 border border-success text-success"><i class="fa-solid fa-circle-check me-1"></i> Hoạt động</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <!-- Nút Khóa / Mở khóa trạng thái -->
                                    <?php if ($user->id !== $_SESSION['user']['id']): ?>
                                        <a href="/webbanhang/index.php?url=customer/toggleStatus/<?php echo $user->id; ?>" 
                                           class="btn btn-sm <?php echo (isset($user->status) && (int)$user->status === 0) ? 'btn-outline-success' : 'btn-outline-danger'; ?>"
                                           onclick="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái hoạt động của tài khoản này?');"
                                           title="Khóa/Mở khóa tài khoản">
                                            <i class="fa-solid <?php echo (isset($user->status) && (int)$user->status === 0) ? 'fa-lock-open' : 'fa-user-slash'; ?>"></i>
                                        </a>

                                        <!-- Nút Thăng cấp / Giáng chức quyền lực -->
                                        <a href="/webbanhang/index.php?url=customer/toggleRole/<?php echo $user->id; ?>" 
                                           class="btn btn-sm btn-outline-warning"
                                           onclick="return confirm('Bạn có chắc chắn muốn thay đổi chức vụ và quyền hạn của tài khoản này?');"
                                           title="Thay đổi quyền Admin">
                                            <i class="fa-solid fa-arrows-spin"></i> Quyền
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Tài khoản của bạn</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Chưa có tài khoản khách hàng nào đăng ký hệ thống.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>