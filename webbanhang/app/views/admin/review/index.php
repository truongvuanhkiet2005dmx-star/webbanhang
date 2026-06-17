<?php include_once dirname(__DIR__) . '/shares/header.php'; ?>

<div class="container-fluid my-5 text-white" style="background-color: #0f172a; min-height: 100vh; padding: 30px;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="text-warning"><i class="fa-solid fa-star-half-stroke me-2"></i>QUẢN LÝ ĐÁNH GIÁ SẢN PHẨM</h2>
        <span class="badge bg-secondary p-2">Mục 2.5 Báo cáo mẫu</span>
    </div>

    <div class="table-responsive bg-dark border border-secondary rounded p-3">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-warning border-bottom border-secondary">
                    <th style="width: 5%">ID</th>
                    <th style="width: 15%">Khách hàng</th>
                    <th style="width: 25%">Tên sản phẩm</th>
                    <th style="width: 20%">Mức độ đánh giá (Số sao)</th>
                    <th style="width: 25%">Nội dung nhận xét</th>
                    <th style="width: 10%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $rv): ?>
                        <tr>
                            <td><?php echo $rv->id; ?></td>
                            <td><strong class="text-info"><?php echo htmlspecialchars($rv->fullname ?? $rv->username, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td><span class="text-white-50"><?php echo htmlspecialchars($rv->product_name, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td>
                                <?php 
                                    $stars = (int)$rv->rating;
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $stars) {
                                            echo '<i class="fa-solid fa-star text-warning me-1"></i>';
                                        } else {
                                            echo '<i class="fa-regular fa-star text-muted me-1"></i>';
                                        }
                                    }
                                ?>
                            </td>
                            <td><span class="fst-italic text-light">"<?php echo htmlspecialchars($rv->comment, ENT_QUOTES, 'UTF-8'); ?>"</span></td>
                            <td class="text-center">
                                <a href="/webbanhang/index.php?url=admin/reviewDelete/<?php echo $rv->id; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn gỡ bỏ đánh giá này khỏi hệ thống không?');">
                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Chưa có khách hàng nào thực hiện đánh giá sao.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once dirname(__DIR__) . '/shares/footer.php'; ?>