<?php
include_once dirname(__DIR__) . '/shares/header.php';
?>

<div class="container-fluid my-5 text-white" style="background-color: #111; min-height: 100vh; padding: 30px; border-radius: 10px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning"><i class="fa-solid fa-chart-line me-2"></i>TỔNG QUAN TÌNH HÌNH KINH DOANH</h2>
        <span class="badge bg-warning text-dark p-2">Quyền: Quản trị viên</span>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <div class="p-3 bg-dark border border-warning rounded shadow-sm text-center">
                <h6 class="text-secondary">DOANH THU THÁNG</h6>
                <h3 class="text-warning">154,200,000 đ</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-dark border border-warning rounded shadow-sm text-center">
                <h6 class="text-secondary">SẢN PHẨM ĐÃ BÁN</h6>
                <h3 class="text-info">420 Đôi</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-dark border border-warning rounded shadow-sm text-center">
                <h6 class="text-secondary">HÓA ĐƠN MỚI</h6>
                <h3 class="text-success">28 Đơn</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-dark border border-warning rounded shadow-sm text-center">
                <h6 class="text-secondary">VOUCHER ĐANG CHẠY</h6>
                <h3 class="text-danger">5 Mã</h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="p-3 bg-dark border border-secondary rounded shadow">
                <h5 class="text-warning mb-3"><i class="fa-solid fa-chart-area me-2"></i>Biểu đồ vùng: Doanh thu theo tuần</h5>
                <canvas id="areaChart" style="max-height: 250px;"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-3 bg-dark border border-secondary rounded shadow">
                <h5 class="text-info mb-3"><i class="fa-solid fa-chart-bar me-2"></i>Biểu đồ cột: Số lượng sản phẩm bán ra</h5>
                <canvas id="barChart" style="max-height: 250px;"></canvas>
            </div>
        </div>

        <div class="col-md-6 mx-auto">
            <div class="p-3 bg-dark border border-secondary rounded shadow">
                <h5 class="text-success mb-3"><i class="fa-solid fa-chart-pie me-2"></i>Biểu đồ tròn: Tỷ lệ trạng thái đơn hàng</h5>
                <canvas id="pieChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Khởi tạo Biểu đồ vùng (Area Chart)
    const ctxArea = document.getElementById('areaChart').getContext('2d');
    new Chart(ctxArea, {
        type: 'line',
        data: {
            labels: ['Tuần 1', ['Tuần 2'], 'Tuần 3', 'Tuần 4'],
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: [35000000, 42000000, 38000000, 39200000],
                backgroundColor: 'rgba(255, 193, 7, 0.2)',
                borderColor: '#ffc107',
                borderWidth: 2,
                fill: true, // Tạo hiệu ứng vùng
                tension: 0.4
            }]
        }
    });

    // 2. Khởi tạo Biểu đồ cột (Bar Chart)
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Nike Air Force', 'Adidas Forum', 'Jordan 1', 'Puma Palermo', 'Vans Old Skool'],
            datasets: [{
                label: 'Số đôi bán ra',
                data: [120, 95, 140, 45, 60],
                backgroundColor: '#0dcaf0',
                borderColor: '#0dcaf0',
                borderWidth: 1
            }]
        }
    });

    // 3. Khởi tạo Biểu đồ tròn (Pie Chart)
    const ctxPie = document.getElementById('pieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Đang xử lý', 'Đã giao hàng', 'Đã hủy đơn'],
            datasets: [{
                data: [15, 75, 10],
                backgroundColor: ['#ffc107', '#198754', '#dc3545']
            }]
        }
    });
</script>

<?php
include_once dirname(__DIR__) . '/shares/footer.php';
?>