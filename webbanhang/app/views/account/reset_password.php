<?php include 'app/views/shares/header.php'; ?>
<section class="py-5">
  <div class="container text-center col-md-5">
    <div class="card bg-dark text-white p-5 shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
      <form action="/webbanhang/index.php?url=account/resetPassword&token=<?= htmlspecialchars($_GET['token'] ?? '') ?>" method="post">
        <h3 class="text-warning fw-bold mb-4">Thiết lập mật khẩu mới</h3>
        
        <?php if(isset($error)): ?><div class="alert alert-danger text-start"><?= $error ?></div><?php endif; ?>

        <div class="mb-3 text-start">
          <label class="form-label text-white-50 small fw-semibold">Mật khẩu mới</label>
          <input type="password" name="password" class="form-control bg-secondary text-white border-0 form-control-lg" placeholder="Mật khẩu mới (tối thiểu 8 ký tự)" required />
        </div>
        <div class="mb-4 text-start">
          <label class="form-label text-white-50 small fw-semibold">Xác nhận mật khẩu mới</label>
          <input type="password" name="confirmpassword" class="form-control bg-secondary text-white border-0 form-control-lg" placeholder="Xác nhận mật khẩu mới" required />
        </div>
        <button class="btn btn-outline-warning fw-bold w-100 btn-lg" type="submit">ĐỔI MẬT KHẨU</button>
      </form>
    </div>
  </div>
</section>
<?php include 'app/views/shares/footer.php'; ?>