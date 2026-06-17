<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        background-color: #0f172a;
        color: #f8fafc;
    }

    .success-box {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        max-width: 600px;
        margin: 60px auto;
    }

    .icon-glow-success {
        font-size: 5rem;
        color: #10b981;
        text-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
    }

    .btn-home-glow {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        font-weight: 700;
        border: none;
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
        transition: all 0.3s ease;
    }

    .btn-home-glow:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6);
        transform: translateY(-1px);
        color: #ffffff;
    }
</style>

<div class="container mt-4 mb-4 animate__animated animate__zoomIn">
    
    <div class="card success-box border-0 shadow-lg p-5 text-center">
        
        <div class="mb-4 animate__animated animate__heartBeat animate__delay-1s">
            <i class="fas fa-check-circle icon-glow-success"></i>
        </div>

        <h2 class="fw-bold text-white mb-2 text-uppercase tracking-wide">Đặt Hàng Thành Công!</h2>
        <p class="text-success small fw-semibold mb-4">Hệ thống đã ghi nhận đơn hàng công nghệ của bạn.</p>
        
        <div class="p-3 rounded-3 mb-4 text-start small border border-secondary border-opacity-25 bg-secondary bg-opacity-10">
            <p class="text-white-50 mb-2"><i class="fas fa-info-circle text-warning me-2"></i><strong>Lưu ý dành cho bạn:</strong></p>
            <ul class="text-white-50 mb-0 ps-3" style="line-height: 1.6;">
                <li>Nhân viên tổng đài sẽ liên hệ với bạn qua số điện thoại để xác nhận trong vòng 15 phút.</li>
                <li>Dữ liệu giỏ hàng hiện tại của bạn đã được dọn sạch an toàn trên hệ thống.</li>
                <li>Mọi chi tiết thắc mắc vui lòng liên hệ đội ngũ Developer: <b>Lợi, Phú, Bảo, Phát, Huy, Kiệt</b>.</li>
            </ul>
        </div>

        <p class="text-white-50 small mb-4">Cảm ơn bạn đã tin tưởng và lựa chọn thiết bị của chúng tôi!</p>

        <div class="pt-2 border-top border-secondary border-opacity-50">
            <a href="/webbanhang/index.php?url=product" class="btn btn-home-glow btn-lg px-5 py-3 w-100 uppercase tracking-wider text-decoration-none text-center">
                <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
            </a>
        </div>

    </div>

</div>

<?php include 'app/views/shares/footer.php'; ?>