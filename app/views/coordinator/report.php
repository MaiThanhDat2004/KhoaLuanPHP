<?php
$page_title  = 'Báo cáo thống kê';
$active_menu = 'report';
$incident_labels = ['delivery_failed'=>'Giao thất bại','customer_absent'=>'Khách vắng','cargo_damaged'=>'Hàng hư','other'=>'Khác'];
ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Thống kê & Báo cáo</h4>
    <p>Tổng hợp hoạt động vận chuyển</p>
  </div>
  <!-- Bộ lọc thời gian -->
  <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
    <input type="hidden" name="page" value="coordinator_report">
    <select name="period" class="form-select" style="width:160px;font-size:.85rem" onchange="this.form.submit()">
      <option value="7"  <?= $period=='7' ?'selected':'' ?>>7 ngày gần nhất</option>
      <option value="30" <?= $period=='30'?'selected':'' ?>>30 ngày gần nhất</option>
      <option value="90" <?= $period=='90'?'selected':'' ?>>90 ngày gần nhất</option>
    </select>
  </form>
</div>

<!-- ── STAT CARDS ─────────────────────────────────────────── -->
<div class="row g-3 mb-4">
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EFF6FF"><i class="bi bi-box-seam" style="color:#3B82F6"></i></div>
      <div><h3><?= $summary['total_orders'] ?></h3><p>Tổng đơn</p></div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $summary['delivered'] ?></h3><p>Đã giao</p></div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEE2E2"><i class="bi bi-x-circle" style="color:#DC2626"></i></div>
      <div><h3><?= $summary['failed'] ?></h3><p>Thất bại</p></div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#F0FDF4"><i class="bi bi-percent" style="color:#16A34A"></i></div>
      <div><h3><?= $summary['success_rate'] ?>%</h3><p>Tỷ lệ thành công</p></div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-cash-coin" style="color:var(--orange)"></i></div>
      <div><h3 style="font-size:1.1rem"><?= number_format($summary['total_revenue']/1000000, 1) ?>M</h3><p>Doanh thu đã thu</p></div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-hourglass" style="color:#D97706"></i></div>
      <div><h3 style="font-size:1.1rem"><?= number_format($summary['pending_revenue']/1000000, 1) ?>M</h3><p>Chưa thu</p></div>
    </div>
  </div>
</div>

<!-- ── ROW 1: Biểu đồ đơn hàng + doanh thu ─────────────── -->
<div class="row g-3 mb-3">
  <div class="col-md-7">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:16px">
        <i class="bi bi-graph-up me-2" style="color:var(--orange)"></i>Đơn hàng theo ngày
        <span style="font-size:.75rem;font-weight:400;color:#6b7280">— <?= $period ?> ngày gần nhất</span>
      </h6>
      <canvas id="chart-orders-day" height="130"></canvas>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:16px">
        <i class="bi bi-cash-stack me-2" style="color:var(--orange)"></i>Doanh thu theo ngày (×1000đ)
      </h6>
      <canvas id="chart-revenue-day" height="130"></canvas>
    </div>
  </div>
</div>

<!-- ── ROW 2: Hiệu suất tài xế + loại xe ────────────────── -->
<div class="row g-3 mb-3">
  <div class="col-md-8">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px">
        <i class="bi bi-person-badge me-2" style="color:var(--orange)"></i>Hiệu suất tài xế
      </h6>
      <?php if(empty($driver_stats)): ?>
        <div class="text-center text-muted py-3">Chưa có dữ liệu trong kỳ này</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table mb-0" style="font-size:.83rem">
          <thead>
            <tr>
              <th>Tài xế</th>
              <th style="text-align:center">Tổng đơn</th>
              <th style="text-align:center">Đã giao</th>
              <th style="text-align:center">Thất bại</th>
              <th style="text-align:center">Tỷ lệ</th>
              <th style="text-align:right">Tổng km</th>
              <th style="text-align:right">Doanh thu</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($driver_stats as $d):
            $rate = $d['total_orders'] > 0 ? round($d['delivered']/$d['total_orders']*100) : 0;
            $rate_color = $rate >= 90 ? '#16A34A' : ($rate >= 70 ? '#D97706' : '#DC2626');
          ?>
          <tr>
            <td><strong><?= htmlspecialchars($d['full_name']) ?></strong></td>
            <td style="text-align:center"><?= $d['total_orders'] ?></td>
            <td style="text-align:center;color:#16A34A;font-weight:600"><?= $d['delivered'] ?></td>
            <td style="text-align:center;color:#DC2626"><?= $d['failed'] ?></td>
            <td style="text-align:center">
              <span style="background:<?= $rate_color ?>22;color:<?= $rate_color ?>;padding:2px 8px;border-radius:20px;font-weight:600;font-size:.78rem"><?= $rate ?>%</span>
            </td>
            <td style="text-align:right"><?= number_format($d['total_km'],1) ?> km</td>
            <td style="text-align:right;color:var(--orange);font-weight:600"><?= number_format($d['total_revenue']) ?>đ</td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card-custom mb-3">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px">
        <i class="bi bi-truck me-2" style="color:var(--orange)"></i>Phân bổ theo loại xe
      </h6>
      <?php if(empty($by_vehicle_type)): ?>
        <div class="text-center text-muted py-2" style="font-size:.83rem">Chưa có dữ liệu</div>
      <?php else: ?>
      <?php foreach($by_vehicle_type as $v): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f3f4f6;font-size:.83rem">
        <span><?= htmlspecialchars($v['name']) ?></span>
        <div style="text-align:right">
          <strong><?= $v['total'] ?> đơn</strong>
          <div style="font-size:.72rem;color:var(--orange)"><?= number_format($v['revenue']) ?>đ</div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Sự cố -->
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px">
        <i class="bi bi-exclamation-triangle me-2" style="color:#D97706"></i>Sự cố ghi nhận
      </h6>
      <?php if(empty($incidents_by_type)): ?>
        <div class="text-center text-muted py-2" style="font-size:.83rem">Không có sự cố</div>
      <?php else: ?>
      <?php foreach($incidents_by_type as $inc): ?>
      <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f3f4f6;font-size:.83rem">
        <span><?= $incident_labels[$inc['type']] ?? $inc['type'] ?></span>
        <span style="background:#FEF3C7;color:#92400E;padding:1px 8px;border-radius:10px;font-weight:600"><?= $inc['total'] ?></span>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ── Top khách hàng ─────────────────────────────────────── -->
<div class="card-custom">
  <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px">
    <i class="bi bi-people me-2" style="color:var(--orange)"></i>Top khách hàng
  </h6>
  <?php if(empty($top_customers)): ?>
    <div class="text-center text-muted py-3">Chưa có dữ liệu</div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table mb-0" style="font-size:.83rem">
      <thead>
        <tr>
          <th>#</th><th>Khách hàng</th><th style="text-align:center">Tổng đơn</th>
          <th style="text-align:center">Đã giao</th><th style="text-align:center">Hủy/Thất bại</th>
          <th style="text-align:right">Chi tiêu</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($top_customers as $i=>$c): ?>
      <tr>
        <td style="color:#9ca3af"><?= $i+1 ?></td>
        <td>
          <div style="font-weight:600"><?= htmlspecialchars($c['full_name']) ?></div>
          <div style="font-size:.75rem;color:#9ca3af"><?= htmlspecialchars($c['phone']??'') ?></div>
        </td>
        <td style="text-align:center"><?= $c['total_orders'] ?></td>
        <td style="text-align:center;color:#16A34A;font-weight:600"><?= $c['delivered'] ?></td>
        <td style="text-align:center;color:#DC2626"><?= $c['cancelled'] ?></td>
        <td style="text-align:right;color:var(--orange);font-weight:600"><?= number_format($c['total_spent']) ?>đ</td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();

$json_day_labels    = json_encode($day_labels);
$json_day_total     = json_encode($day_total);
$json_day_delivered = json_encode($day_delivered);
$json_day_failed    = json_encode($day_failed);
$json_rev_labels    = json_encode($rev_labels);
$json_rev_data      = json_encode($rev_data);

ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  Chart.defaults.font.family = "'Segoe UI', sans-serif";
  Chart.defaults.color = '#6b7280';

  // Biểu đồ đơn hàng theo ngày
  new Chart(document.getElementById('chart-orders-day'), {
    type: 'bar',
    data: {
      labels: <?= $json_day_labels ?>,
      datasets: [
        {
          label: 'Tổng đơn',
          data: <?= $json_day_total ?>,
          backgroundColor: 'rgba(59,130,246,.15)',
          borderColor: '#3B82F6',
          borderWidth: 1.5,
          borderRadius: 4,
        },
        {
          label: 'Đã giao',
          data: <?= $json_day_delivered ?>,
          backgroundColor: 'rgba(34,197,94,.6)',
          borderColor: '#16A34A',
          borderWidth: 1.5,
          borderRadius: 4,
        },
        {
          label: 'Thất bại',
          data: <?= $json_day_failed ?>,
          backgroundColor: 'rgba(239,68,68,.6)',
          borderColor: '#DC2626',
          borderWidth: 1.5,
          borderRadius: 4,
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } }
      },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f3f4f6' } }
      }
    }
  });

  // Biểu đồ doanh thu theo ngày
  new Chart(document.getElementById('chart-revenue-day'), {
    type: 'line',
    data: {
      labels: <?= $json_rev_labels ?>,
      datasets: [{
        label: 'Doanh thu',
        data: <?= $json_rev_data ?>,
        borderColor: '#F97316',
        backgroundColor: 'rgba(249,115,22,.08)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#F97316',
        pointRadius: 3,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, grid: { color: '#f3f4f6' } }
      }
    }
  });
});
</script>
<?php
$extra_js = ob_get_clean();
include 'app/views/layouts/coordinator.php';