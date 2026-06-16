<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1d20;
            margin: 0;
            padding: 20px;
        }
        .profile-container {
            display: flex;
            max-width: 1000px;
            margin: 50px auto;
            background-color: #212529;
            color: #fff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            gap: 40px;
        }
        /* Cột trái */
        .profile-sidebar {
            flex: 1;
            border-right: 1px solid #343a40;
            padding-right: 40px;
            text-align: center;
        }
        .avatar-box img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid #198754;
        }
        .sidebar-btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            background-color: #1f2327;
            color: #fff;
            border: 1px solid #495057;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
        }
        .sidebar-btn:hover {
            background-color: #2b3035;
            border-color: #198754;
        }
        /* Cột phải */
        .profile-content {
            flex: 2;
        }
        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            color: #adb5bd;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .form-group input {
            padding: 14px 20px;
            background-color: #2b3035;
            border: 1px solid #3c4146;
            color: #ffffff;
            border-radius: 30px; /* Thiết kế bo dẹt dài hai đầu chuẩn mẫu */
            font-size: 15px;
        }
        .form-group input:focus {
            border-color: #198754;
            outline: none;
        }
        .btn-submit {
            background-color: #198754;
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            float: right;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background-color: #157347;
        }
        .alert-success {
            padding: 12px 20px;
            background-color: #d1e7dd;
            color: #0f5132;
            border-radius: 20px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <!-- BÊN TRÁI: AVATAR VÀ DIỆN MẠO TĨNH -->
    <div class="profile-sidebar">
        <div class="avatar-box">
            <img src="https://www.w3schools.com/howto/img_avatar.png" alt="Avatar">
            <h3 style="margin: 10px 0 5px 0;"><?= htmlspecialchars($user->username ?? 'user') ?></h3>
            <p style="color: #6c757d; margin: 0; font-size: 14px;"><?= htmlspecialchars($user->email ?? '') ?></p>
        </div>
        <hr style="border-color: #2b3035; margin: 25px 0;">
        <a href="/webbanhang/index.php?url=order/history" class="sidebar-btn">Lịch sử đơn hàng</a>
        <a href="/webbanhang/index.php?url=account/changepassword" class="sidebar-btn">Thay đổi mật khẩu</a>
    </div>

    <!-- BÊN PHẢI: FORM TỰ GÕ VÀ CẬP NHẬT -->
    <div class="profile-content">
        <h2 style="font-size: 24px; margin-top: 0; margin-bottom: 25px;">Thông tin cá nhân</h2>

        <!-- Thông báo cập nhật thành công nếu có -->
        <?php if(!empty($_SESSION['success_profile'])): ?>
            <div class="alert-success">
                <?= $_SESSION['success_profile']; unset($_SESSION['success_profile']); ?>
            </div>
        <?php endif; ?>

        <form action="/webbanhang/index.php?url=account/updateprofile" method="POST">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($user->fullname ?? '') ?>" placeholder="Nhập họ và tên của bạn">
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>" placeholder="Nhập số điện thoại">
            </div>

            <div class="form-group">
                <label>Địa chỉ Email (Không được sửa)</label>
                <input type="email" value="<?= htmlspecialchars($user->email ?? '') ?>" disabled style="background-color: #1f2327; color: #6c757d;">
            </div>

            <div class="form-group">
                <label>Địa chỉ thường trú</label>
                <input type="text" name="address" value="<?= htmlspecialchars($user->address ?? '') ?>" placeholder="Nhập số nhà, tên đường, quận/huyện...">
            </div>

            <button type="submit" class="btn-submit">Cập nhật</button>
        </form>
    </div>
</div>

</body>
</html>