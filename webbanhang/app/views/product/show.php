<?php include_once dirname(__DIR__) . '/shares/header.php'; ?>

<div class="container my-5 text-white" style="background-color: #0f172a; border-radius: 12px; padding: 30px;">
    <!-- 1. THÔNG TIN CHI TIẾT SẢN PHẨM -->
    <div class="row g-5 mb-5">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-6 text-center">
            <div class="p-3 bg-dark border border-secondary rounded-3 shadow">
                <?php if (!empty($product->image)): ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;" alt="<?php echo htmlspecialchars($product->name); ?>">
                <?php else: ?>
                    <div class="py-5 text-muted"><i class="fa-solid fa-image fa-4x mb-3"></i><br>Không có hình ảnh</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chi tiết thông tin và giá cả -->
        <div class="col-md-6">
            <h1 class="text-warning fw-bold mb-3"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h1>
            
            <!-- Điểm Đánh Giá Trung Bình (Mục 2.5) -->
            <div class="d-flex align-items-center mb-4">
                <div class="text-warning me-2" style="font-size: 1.25rem;">
                    <?php 
                        $floorRating = floor($avgRating);
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $floorRating) {
                                echo '<i class="fa-solid fa-star text-warning me-1"></i>';
                            } else {
                                echo '<i class="fa-regular fa-star text-muted me-1"></i>';
                            }
                        }
                    ?>
                </div>
                <span class="fw-bold text-white me-2"><?php echo $avgRating; ?>/5</span>
                <span class="text-muted">(<?php echo $totalReviews; ?> lượt đánh giá)</span>
            </div>

            <h3 class="text-success fw-bold mb-4"><?php echo number_format($product->price, 0, ',', '.'); ?> đ</h3>
            
            <p class="text-light mb-4" style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?></p>
            
            <a href="/webbanhang/index.php?url=product/addToCart/<?php echo $product->id; ?>" class="btn btn-warning btn-lg px-5 py-3 fw-bold shadow">
                <i class="fa-solid fa-cart-plus me-2"></i>THÊM VÀO GIỎ HÀNG
            </a>
        </div>
    </div>

    <!-- 2. PHÂN HỆ ĐÁNH GIÁ SẢN PHẨM (MỤC 2.5) -->
    <div class="card bg-dark border-secondary p-4 mb-5 shadow-sm rounded-3">
        <h4 class="text-warning mb-4 border-bottom border-secondary pb-2">
            <i class="fa-solid fa-star-half-stroke me-2"></i>ĐÁNH GIÁ TỪ KHÁCH HÀNG
        </h4>
        <div class="row">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rv): ?>
                    <div class="col-md-12 border-bottom border-secondary pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong class="text-info"><?php echo htmlspecialchars($rv->fullname ?? $rv->username, ENT_QUOTES, 'UTF-8'); ?></strong>
                                <span class="text-warning ms-3">
                                    <?php 
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= (int)$rv->rating) {
                                                echo '<i class="fa-solid fa-star me-1"></i>';
                                            } else {
                                                echo '<i class="fa-regular fa-star text-muted me-1"></i>';
                                            }
                                        }
                                    ?>
                                </span>
                            </div>
                            <small class="text-muted"><?php echo $rv->created_at; ?></small>
                        </div>
                        <p class="mb-0 text-light fst-italic">"<?php echo htmlspecialchars($rv->comment, ENT_QUOTES, 'UTF-8'); ?>"</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted col-12">
                    <i class="fa-solid fa-comment-slash fa-2x mb-2"></i><br>Chưa có đánh giá sao nào cho sản phẩm này.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 3. PHÂN HỆ BÌNH LUẬN & HỎI ĐÁP (MỤC 2.6) -->
    <div class="card bg-dark border-secondary p-4 shadow-sm rounded-3">
        <h4 class="text-warning mb-4 border-bottom border-secondary pb-2">
            <i class="fa-solid fa-comments me-2"></i>BÌNH LUẬN & HỎI ĐÁP
        </h4>

        <!-- Khung Gửi Bình Luận Mới (Nếu Đăng Nhập) -->
        <?php if (isset($_SESSION['user'])): ?>
            <form action="/webbanhang/index.php?url=comment/add" method="POST" class="mb-5">
                <input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
                <div class="mb-3">
                    <label for="content" class="form-label text-white-50">Viết bình luận của bạn:</label>
                    <textarea class="form-control bg-dark border-secondary text-white" id="content" name="content" rows="3" placeholder="Nhập câu hỏi hoặc cảm nghĩ về sản phẩm..." required></textarea>
                </div>
                <button type="submit" class="btn btn-info fw-semibold text-dark px-4"><i class="fa-solid fa-paper-plane me-1"></i> Gửi bình luận</button>
            </form>
        <?php else: ?>
            <div class="alert alert-warning bg-warning bg-opacity-10 border-warning text-warning text-center mb-5">
                Bạn cần <a href="/webbanhang/index.php?url=account/login" class="alert-link">Đăng nhập</a> để tham gia bình luận sản phẩm này.
            </div>
        <?php endif; ?>

        <!-- Đổ danh sách bình luận đã có -->
        <div class="comment-list">
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $cm): ?>
                    <div class="mb-4 p-3 rounded bg-secondary bg-opacity-10 border border-secondary">
                        <div class="d-flex justify-content-between mb-2">
                            <strong class="text-info"><?php echo htmlspecialchars($cm->fullname ?? $cm->username, ENT_QUOTES, 'UTF-8'); ?></strong>
                            <small class="text-muted"><?php echo $cm->created_at; ?></small>
                        </div>
                        <p class="mb-2 text-light"><?php echo htmlspecialchars($cm->content, ENT_QUOTES, 'UTF-8'); ?></p>

                        <!-- Phản hồi của Admin (nếu có) -->
                        <?php if (!empty($cm->reply_content)): ?>
                            <div class="mt-3 p-3 rounded bg-dark border-start border-success border-4" style="margin-left: 20px;">
                                <div class="d-flex align-items-center mb-1 text-success">
                                    <i class="fa-solid fa-user-shield me-2"></i><strong>Quản trị viên trả lời:</strong>
                                </div>
                                <p class="mb-0 text-white-50"><?php echo htmlspecialchars($cm->reply_content, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    Chưa có bình luận thảo luận nào cho sản phẩm này.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once dirname(__DIR__) . '/shares/footer.php'; ?>