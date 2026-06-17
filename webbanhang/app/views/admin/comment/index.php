<?php 
// Nạp Header hệ thống bằng đường dẫn tuyệt đối động an toàn 100%
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/header.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/header.php';
}
?>

<div class="container-fluid my-5 text-white animate__animated animate__fadeIn" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning fw-bold"><i class="fa-solid fa-comments me-2"></i>QUẢN LÝ BÌNH LUẬN KHÁCH HÀNG</h2>
        <span class="badge bg-secondary p-2">Mục 2.6 Báo cáo mẫu</span>
    </div>

    <div class="table-responsive bg-dark border border-secondary rounded-3 p-3" style="background-color: #1e293b !important; border-color: #334155 !important;">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 5%">ID</th>
                    <th style="width: 15%">Khách hàng</th>
                    <th style="width: 20%">Sản phẩm</th>
                    <th style="width: 25%">Nội dung bình luận</th>
                    <th style="width: 25%">Phản hồi của Admin</th>
                    <th style="width: 10%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $cm): ?>
                        <tr>
                            <td><?php echo $cm->id; ?></td>
                            <td>
                                <strong class="text-info"><?php echo htmlspecialchars($cm->fullname ?? $cm->username, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </td>
                            <td><span class="text-white-50"><?php echo htmlspecialchars($cm->product_name, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><?php echo htmlspecialchars($cm->content, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php if (!empty($cm->reply_content)): ?>
                                    <div class="p-2 rounded bg-secondary bg-opacity-25 border border-success text-success" style="font-size: 0.9rem;">
                                        <i class="fa-solid fa-reply me-1"></i> <?php echo htmlspecialchars($cm->reply_content, ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php else: ?>
                                    <!-- Form gõ phản hồi nhanh tại chỗ nếu chưa trả lời -->
                                    <form action="/webbanhang/index.php?url=admin/commentReply" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="id" value="<?php echo $cm->id; ?>">
                                        <input type="text" name="reply_content" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Gõ câu trả lời..." required style="background-color: #0f172a !important;">
                                        <button type="submit" class="btn btn-sm btn-success px-2"><i class="fa-solid fa-paper-plane"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/webbanhang/index.php?url=admin/commentDelete/<?php echo $cm->id; ?>" 
                                   class="btn btn-sm btn-outline-danger px-3 rounded-pill" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa bình luận này không?');">
                                    <i class="fa-solid fa-trash-can me-1"></i> Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fa-solid fa-comment-slash fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0 fs-5">Hệ thống chưa ghi nhận bình luận nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Nạp Footer hệ thống
if (defined('ROOT_PATH')) {
    include_once ROOT_PATH . 'app/views/shares/footer.php';
} else {
    include_once $_SERVER['DOCUMENT_ROOT'] . '/webbanhang/app/views/shares/footer.php';
}
?>