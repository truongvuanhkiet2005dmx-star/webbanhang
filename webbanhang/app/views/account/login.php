<?php include 'app/views/shares/header.php'; ?>

<section class="py-5">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-dark text-white shadow-lg" style="border-radius: 1rem; border: 1px solid #343a40;">
          <div class="card-body p-5 text-center">

            <form action="/webbanhang/index.php?url=account/checklogin" method="post">

              <div class="mb-md-5 mt-md-4 pb-3">

                <h2 class="fw-bold mb-2 text-uppercase tracking-wide text-warning">Đăng Nhập</h2>
                <p class="text-white-50 mb-4">Vui lòng nhập tài khoản và mật khẩu của bạn!</p>

                <?php if (isset($errors['login'])): ?>
                  <div class="alert alert-danger text-start mb-4" role="alert" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $errors['login']; ?>
                  </div>
                <?php endif; ?>

                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="username">Tên tài khoản</label>
                  <input type="text" id="username" name="username" class="form-control form-control-lg bg-secondary text-white border-0" placeholder="Nhập tên tài khoản của bạn" value="<?php echo htmlspecialchars($username ?? ''); ?>" required />
                </div>

                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label text-white-50 small fw-semibold" for="password">Mật khẩu</label>
                  <input type="password" id="password" name="password" class="form-control form-control-lg bg-secondary text-white border-0" placeholder="Nhập mật khẩu của bạn" required />
                </div>

                <p class="small mb-4 text-end">
                  <a class="text-white-50 text-decoration-none" href="/webbanhang/index.php?url=account/forgotPassword">Quên mật khẩu?</a>
                </p>

                <button class="btn btn-outline-warning btn-lg px-5 fw-bold w-100" type="submit">ĐĂNG NHẬP</button>

                <div class="d-flex justify-content-center text-center gap-3 mt-4">
                  <a href="#!" class="text-white-50"><i class="fab fa-facebook-f fa-lg"></i></a>
                  <a href="#!" class="text-white-50"><i class="fab fa-twitter fa-lg"></i></a>
                  <a href="#!" class="text-white-50"><i class="fab fa-google fa-lg"></i></a>
                </div>

              </div>

              <div class="border-top border-secondary pt-3">
                <p class="mb-0 text-white-50">Bạn chưa có tài khoản? <a href="/webbanhang/index.php?url=account/register" class="text-warning fw-bold text-decoration-none">Đăng ký ngay</a></p>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>