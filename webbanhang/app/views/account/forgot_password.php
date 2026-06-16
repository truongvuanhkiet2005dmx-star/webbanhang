<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - WEBBANHANG STORE</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1d20;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .container {
            background-color: #212529;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 450px;
        }
        h2 {
            color: #198754;
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #adb5bd;
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            color: #ced4da;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }
        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #495057;
            background-color: #2b3035;
            color: #ffffff;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }
        input[type="email"]:focus {
            outline: none;
            border-color: #198754;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #198754;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-submit:hover {
            background-color: #157347;
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.4;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        .back-to-login {
            text-align: center;
            margin-top: 25px;
        }
        .back-to-login a {
            color: #198754;
            text-decoration: none;
            font-size: 14px;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
        /* Khu vực hiển thị Log Debug SMTP */
        .debug-panel {
            width: 100%;
            max-width: 800px;
            margin-top: 30px;
            background-color: #000000;
            color: #00ff00;
            font-family: 'Courier New', Courier, monospace;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #333;
            overflow-x: auto;
            font-size: 13px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        .debug-title {
            color: #ffc107;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px dashed #333;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Quên mật khẩu</h2>
        <div class="subtitle">Nhập email đăng ký để nhận liên kết đặt lại mật khẩu mới.</div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="/webbanhang/index.php?url=account/sendresetlink" method="POST">
            <div class="form-group">
                <label for="email">Địa chỉ Email</label>
                <input type="email" id="email" name="email" placeholder="Nhập email của bạn (ví dụ: kiet@example.com)" required autocomplete="off">
            </div>
            
            <button type="submit" class="btn-submit">Cấp lại mật khẩu</button>
        </form>

        <div class="back-to-login">
            <a href="/webbanhang/index.php?url=account/login">← Quay lại đăng nhập</a>
        </div>
    </div>

</body>
</html>