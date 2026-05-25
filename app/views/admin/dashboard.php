<?php
$page_title  = 'Dashboard';
$active_menu = 'admin_dashboard';

// Chuẩn bị dữ liệu cho biểu đồ
$status_labels = ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','assigned'=>'Đã phân công','picked_up'=>'Đã nhận','in_transit'=>'Đang giao','delivered'=>'Đã giao','failed'=>'Thất bại','rejected'=>'Từ chối'];
$status_colors = ['pending'=>'#F59E0B','approved'=>'#3B82F6','assigned'=>'#8B5CF6','picked_up'=>'#F97316','in_transit'=>'#06B6D4','delivered'=>'#22C55E','failed'=>'#EF4444','rejected'=>'#9CA3AF'];

$obs_labels = []; $obs_data = []; $obs_colors = [];
foreach ($order_by_status as $row) {
    $obs_labels[] = $status_labels[$row['status']] ?? $row['status'];
    $obs_data[]   = (int)$row['total'];
    $obs_colors[] = $status_colors[$row['status']] ?? '#9CA3AF';
}

$rev_labels = []; $rev_data = []; $ord_data = [];
$rev_map = []; $ord_map = [];
foreach ($revenue_7days as $r) { $rev_map[$r['date']] = (float)$r['revenue']; }
foreach ($orders_7days  as $r) { $ord_map[$r['date']] = (int)$r['total']; }
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $rev_labels[] = date('d/m', strtotime($d));
    $rev_data[]   = $rev_map[$d] ?? 0;
    $ord_data[]   = $ord_map[$d] ?? 0;
}

$veh_labels = ['available'=>'Sẵn sàng','in_use'=>'Đang chạy','maintenance'=>'Bảo dưỡng'];
$veh_colors = ['available'=>'#22C55E','in_use'=>'#F97316','maintenance'=>'#9CA3AF'];
$veh_data_labels = []; $veh_data_vals = []; $veh_data_colors = [];
foreach ($vehicle_by_status as $row) {
    $veh_data_labels[] = $veh_labels[$row['status']] ?? $row['status'];
    $veh_data_vals[]   = (int)$row['total'];
    $veh_data_colors[] = $veh_colors[$row['status']] ?? '#9CA3AF';
}

ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center">
  <div>
    <h4>Dashboard</h4>
    <p>Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?>!</p>
  </div>
  <div style="display:flex;align-items:center;gap:10px;background:#fff;border-radius:12px;padding:8px 16px;box-shadow:0 2px 8px rgba(0,0,0,.06)">
    <div style="width:34px;height:34px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.9rem"><?= mb_substr($_SESSION['full_name'],0,1) ?></div>
    <div>
      <div style="font-size:.88rem;font-weight:600;color:#374151"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
      <div style="font-size:.75rem;color:#9ca3af">Quản trị viên</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EFF6FF"><i class="bi bi-people-fill" style="color:#3B82F6"></i></div>
      <div><h3><?= $stats['users'] ?></h3><p>Người dùng</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-box-seam-fill" style="color:var(--orange)"></i></div>
      <div><h3><?= $stats['orders'] ?></h3><p>Đơn vận chuyển</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#F0FDF4"><i class="bi bi-truck-fill" style="color:#22C55E"></i></div>
      <div><h3><?= $stats['vehicles'] ?></h3><p>Phương tiện</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF2F2"><i class="bi bi-receipt" style="color:#EF4444"></i></div>
      <div><h3><?= $stats['invoices'] ?></h3><p>Hóa đơn chưa thu</p></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-8">
    <div class="card-custom">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="font-weight:700;color:var(--navy);margin:0"><i class="bi bi-graph-up me-2" style="color:var(--orange)"></i>Hoạt động 7 ngày gần nhất</h6>
        <div style="font-size:.75rem;color:#9ca3af">
          <span style="display:inline-flex;align-items:center;gap:4px;margin-right:10px"><span style="width:10px;height:3px;background:#F97316;display:inline-block;border-radius:2px"></span>Đơn hàng</span>
          <span style="display:inline-flex;align-items:center;gap:4px"><span style="width:10px;height:3px;background:#3B82F6;display:inline-block;border-radius:2px"></span>Doanh thu (×1000đ)</span>
        </div>
      </div>
      <canvas id="chart-activity" height="120"></canvas>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px"><i class="bi bi-pie-chart me-2" style="color:var(--orange)"></i>Trạng thái đơn hàng</h6>
      <canvas id="chart-orders" height="150"></canvas>
      <div class="mt-2" style="font-size:.75rem">
        <?php foreach($obs_labels as $i=>$label): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:3px">
          <span style="display:flex;align-items:center;gap:5px">
            <span style="width:9px;height:9px;border-radius:50%;background:<?= $obs_colors[$i] ?>;display:inline-block"></span><?= $label ?>
          </span>
          <strong><?= $obs_data[$i] ?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px"><i class="bi bi-truck me-2" style="color:var(--orange)"></i>Phương tiện</h6>
      <canvas id="chart-vehicles" height="150"></canvas>
      <div class="mt-2" style="font-size:.75rem">
        <?php foreach($veh_data_labels as $i=>$label): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:3px">
          <span style="display:flex;align-items:center;gap:5px">
            <span style="width:9px;height:9px;border-radius:50%;background:<?= $veh_data_colors[$i] ?>;display:inline-block"></span><?= $label ?>
          </span>
          <strong><?= $veh_data_vals[$i] ?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px"><i class="bi bi-trophy me-2" style="color:#F59E0B"></i>Top tài xế</h6>
      <?php if(empty($top_drivers)): ?>
        <div class="text-center text-muted py-3" style="font-size:.85rem">Chưa có dữ liệu</div>
      <?php else: ?>
      <?php
      $medal_colors = ['#F59E0B','#9CA3AF','#CD7C2F','var(--navy)','var(--navy)'];
      foreach($top_drivers as $i=>$d): ?>
      <div style="display:flex;align-items:center;gap:10px;padding:8px 0;<?= $i<count($top_drivers)-1?'border-bottom:1px solid #f3f4f6':'' ?>">
        <div style="width:28px;height:28px;border-radius:50%;background:<?= $medal_colors[$i] ?>;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;flex-shrink:0"><?= $i+1 ?></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.88rem"><?= htmlspecialchars($d['full_name']) ?></div>
          <div style="font-size:.75rem;color:#9ca3af"><?= $d['total_orders'] ?> đơn đã giao</div>
        </div>
        <div style="font-weight:700;color:var(--orange);font-size:.85rem"><?= number_format($d['total_revenue'] ?? 0) ?>đ</div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:16px"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Thao tác nhanh</h6>
      <a href="index.php?page=admin_users&action=create" class="action-btn"><i class="bi bi-person-plus"></i> Thêm tài khoản mới</a>
      <a href="index.php?page=admin_vehicles&action=create" class="action-btn"><i class="bi bi-truck"></i> Thêm phương tiện</a>
      <a href="index.php?page=admin_pricing" class="action-btn"><i class="bi bi-tags"></i> Cập nhật bảng giá</a>
      <a href="index.php?page=admin_settings" class="action-btn"><i class="bi bi-gear"></i> Cài đặt hệ thống</a>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
$json_rev_labels = json_encode($rev_labels);
$json_rev_data   = json_encode($rev_data);
$json_ord_data   = json_encode($ord_data);
$json_obs_labels = json_encode($obs_labels);
$json_obs_data   = json_encode($obs_data);
$json_obs_colors = json_encode($obs_colors);
$json_veh_labels = json_encode($veh_data_labels);
$json_veh_vals   = json_encode($veh_data_vals);
$json_veh_colors = json_encode($veh_data_colors);
$rev_data_k      = json_encode(array_map(fn($v)=>round($v/1000,1), $rev_data));

ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  Chart.defaults.font.family = "'Segoe UI', sans-serif";
  Chart.defaults.color = '#6b7280';

  new Chart(document.getElementById('chart-activity'), {
    type: 'line',
    data: {
      labels: <?= $json_rev_labels ?>,
      datasets: [
        {
          label: 'Đơn hàng',
          data: <?= $json_ord_data ?>,
          borderColor: '#F97316',
          backgroundColor: 'rgba(249,115,22,.08)',
          fill: true, tension: 0.4,
          pointBackgroundColor: '#F97316', pointRadius: 4,
          yAxisID: 'y'
        },
        {
          label: 'Doanh thu',
          data: <?= $rev_data_k ?>,
          borderColor: '#3B82F6',
          backgroundColor: 'rgba(59,130,246,.06)',
          fill: true, tension: 0.4,
          pointBackgroundColor: '#3B82F6', pointRadius: 4,
          yAxisID: 'y1'
        }
      ]
    },
    options: {
      responsive: true,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { display: false } },
      scales: {
        y:  { beginAtZero:true, grid:{color:'#f3f4f6'}, ticks:{stepSize:1} },
        y1: { beginAtZero:true, position:'right', grid:{drawOnChartArea:false} }
      }
    }
  });

  new Chart(document.getElementById('chart-orders'), {
    type: 'doughnut',
    data: {
      labels: <?= $json_obs_labels ?>,
      datasets: [{ data: <?= $json_obs_data ?>, backgroundColor: <?= $json_obs_colors ?>, borderWidth:2, borderColor:'#fff' }]
    },
    options: {
      responsive:true, cutout:'65%',
      plugins: {
        legend:{display:false},
        tooltip:{callbacks:{label:function(ctx){return ctx.label+': '+ctx.parsed+' đơn';}}}
      }
    }
  });

  new Chart(document.getElementById('chart-vehicles'), {
    type: 'doughnut',
    data: {
      labels: <?= $json_veh_labels ?>,
      datasets: [{ data: <?= $json_veh_vals ?>, backgroundColor: <?= $json_veh_colors ?>, borderWidth:2, borderColor:'#fff' }]
    },
    options: {
      responsive:true, cutout:'60%',
      plugins: {
        legend:{display:false},
        tooltip:{callbacks:{label:function(ctx){return ctx.label+': '+ctx.parsed+' xe';}}}
      }
    }
  });
});
</script>
<?php
$extra_js = ob_get_clean();
include 'app/views/layouts/admin.php';