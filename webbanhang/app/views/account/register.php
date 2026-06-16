<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<section class="py-5 animate__animated animate__fadeIn">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
          <div class="card-body p-5 text-center">

            <form action="/webbanhang/index.php?url=account/save" method="post">

              <div class="mb-md-4 mt-md-2 pb-2">

                <h2 class="fw-bold mb-2 text-uppercase tracking-wide text-success">Đăng Ký</h2>
                <p class="text-white-50 mb-4">Vui lòng điền đầy đủ thông tin để khởi tạo tài khoản mới!</p>

                <?php if (!empty($errors)): ?>
                  <div class="alert alert-danger text-start mb-4" role="alert" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Lỗi đăng ký:</strong>
                    <ul class="mb-0 mt-1 ps-3 small">
                      <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <div class="form-outline form-white mb-3 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="username">Tên tài khoản (Username)</label>
                  <input type="text" id="username" name="username" class="form-control form-control-lg bg-secondary text-white border-0" 
                         placeholder="Nhập tên tài khoản muốn tạo" value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>

                <div class="form-outline form-white mb-3 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="email">Địa chỉ Email</label>
                  <input type="email" id="email" name="email" class="form-control form-control-lg bg-secondary text-white border-0" 
                         placeholder="Ví dụ: kiet@example.com" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>

                <div class="form-outline form-white mb-3 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="password">Mật khẩu</label>
                  <input type="password" id="password" name="password" class="form-control form-control-lg bg-secondary text-white border-0" 
                         placeholder="Nhập mật khẩu bảo mật (tối thiểu 8 ký tự)" required />
                </div>

                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="confirmpassword">Xác nhận mật khẩu</label>
                  <input type="password" id="confirmpassword" name="confirmpassword" class="form-control form-control-lg bg-secondary text-white border-0" 
                         placeholder="Nhập lại mật khẩu phía trên" required />
                </div>

                <button class="btn btn-outline-success btn-lg px-5 fw-bold w-100" type="submit">ĐĂNG KÝ TÀI KHOẢN</button>

              </div>

              <div class="border-top border-secondary pt-3">
                <p class="mb-0 text-white-50">Bạn đã có tài khoản rồi? <a href="/webbanhang/index.php?url=account/login" class="text-success fw-bold text-decoration-none">Đăng nhập ngay</a></p>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>