<?php
$page_title  = 'Cảnh báo & Giám sát';
$active_menu = 'alerts';
ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Cảnh báo & Giám sát</h4>
    <p>Phát hiện sớm rủi ro trong vận chuyển</p>
  </div>
  <?php if($total_alerts > 0): ?>
  <span style="background:#FEE2E2;color:#DC2626;padding:6px 16px;border-radius:20px;font-weight:700;font-size:.9rem">
    <i class="bi bi-exclamation-triangle me-1"></i><?= $total_alerts ?> cảnh báo
  </span>
  <?php else: ?>
  <span style="background:#DCFCE7;color:#16A34A;padding:6px 16px;border-radius:20px;font-weight:700;font-size:.9rem">
    <i class="bi bi-check-circle me-1"></i>Không có cảnh báo
  </span>
  <?php endif; ?>
</div>

<!-- Tổng quan nhanh -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="stat-card" style="border-left:4px solid #DC2626">
      <div class="stat-icon" style="background:#FEF2F2"><i class="bi bi-truck" style="color:#DC2626"></i></div>
      <div><h3 style="color:<?= count($overload_vehicles)>0?'#DC2626':'#16A34A' ?>"><?= count($overload_vehicles) ?></h3><p>Xe quá tải</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left:4px solid #D97706">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-clock-history" style="color:#D97706"></i></div>
      <div><h3 style="color:<?= count($late_orders)>0?'#D97706':'#16A34A' ?>"><?= count($late_orders) ?></h3><p>Đơn chờ quá lâu</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left:4px solid #7C3AED">
      <div class="stat-icon" style="background:#EDE9FE"><i class="bi bi-person-exclamation" style="color:#7C3AED"></i></div>
      <div><h3 style="color:<?= count($busy_drivers)>0?'#7C3AED':'#16A34A' ?>"><?= count($busy_drivers) ?></h3><p>Tài xế quá tải đơn</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left:4px solid #F97316">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-hourglass-split" style="color:#F97316"></i></div>
      <div><h3 style="color:<?= count($pending_late)>0?'#F97316':'#16A34A' ?>"><?= count($pending_late) ?></h3><p>Đơn chờ duyệt lâu</p></div>
    </div>
  </div>
</div>

<!-- 1. Xe quá tải -->
<?php if(!empty($overload_vehicles)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #DC2626">
  <div class="section-title" style="color:#DC2626">
    <i class="bi bi-exclamation-triangle me-1"></i> Xe quá tải trọng
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Biển số</th><th>Loại xe</th><th>Tải trọng tối đa</th><th>Tổng KL đang chở</th><th>Vượt tải</th><th>Tài xế</th><th>Số đơn</th></tr></thead>
      <tbody>
      <?php foreach($overload_vehicles as $v):
        $over = $v['total_weight'] - $v['max_weight'];
      ?>
      <tr style="background:#FEF2F2">
        <td><span style="background:#1A3C5E;color:#fff;padding:3px 10px;border-radius:6px;font-family:monospace;font-size:.85rem"><?= htmlspecialchars($v['license_plate']) ?></span></td>
        <td><?= htmlspecialchars($v['type_name']) ?></td>
        <td><?= number_format($v['max_weight']) ?> kg</td>
        <td><strong style="color:#DC2626"><?= number_format($v['total_weight'],1) ?> kg</strong></td>
        <td><span style="background:#FEE2E2;color:#DC2626;padding:3px 10px;border-radius:20px;font-size:.8rem;font-weight:700">+<?= number_format($over,1) ?> kg</span></td>
        <td><?= htmlspecialchars($v['driver_name']) ?></td>
        <td><?= $v['order_count'] ?> đơn</td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- 2. Đơn chờ quá lâu -->
<?php if(!empty($late_orders)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #D97706">
  <div class="section-title" style="color:#D97706">
    <i class="bi bi-clock-history me-1"></i> Đơn hàng chờ quá lâu (> 60 phút)
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Hàng hóa</th><th>Khách hàng</th><th>Trạng thái</th><th>Thời gian chờ</th><th>Tài xế</th><th></th></tr></thead>
      <tbody>
      <?php
      $sl_map=['pending'=>['Chờ duyệt','s-pending'],'approved'=>['Đã duyệt','s-approved'],'assigned'=>['Đã phân công','s-assigned'],'picked_up'=>['Đã nhận hàng','s-picked_up'],'in_transit'=>['Đang vận chuyển','s-in_transit']];
      foreach($late_orders as $o):
        [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
        $hours = floor($o['wait_minutes']/60);
        $mins  = $o['wait_minutes'] % 60;
        $time_str = $hours > 0 ? "{$hours}h {$mins}p" : "{$mins} phút";
        $urgent = $o['wait_minutes'] > 120;
      ?>
      <tr style="<?= $urgent?'background:#FFFBEB':'' ?>">
        <td><a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" style="color:var(--orange);font-weight:700;text-decoration:none">#<?= $o['id'] ?></a></td>
        <td><?= htmlspecialchars($o['cargo_name']) ?></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= $lb ?></span></td>
        <td>
          <span style="color:<?= $urgent?'#DC2626':'#D97706' ?>;font-weight:700">
            <?= $urgent?'⚠️ ':'' ?><?= $time_str ?>
          </span>
        </td>
        <td><?= $o['driver_name'] ? htmlspecialchars($o['driver_name']) : '<span class="text-muted">Chưa phân công</span>' ?></td>
        <td>
          <a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 10px;font-size:.78rem">
            Xử lý
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- 3. Tài xế quá tải đơn -->
<?php if(!empty($busy_drivers)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #7C3AED">
  <div class="section-title" style="color:#7C3AED">
    <i class="bi bi-person-exclamation me-1"></i> Tài xế đang xử lý nhiều đơn (≥ 2)
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Tài xế</th><th>Số điện thoại</th><th>Số đơn đang chạy</th><th>Tổng khối lượng</th></tr></thead>
      <tbody>
      <?php foreach($busy_drivers as $d): ?>
      <tr>
        <td><strong><?= htmlspecialchars($d['full_name']) ?></strong></td>
        <td><?= htmlspecialchars($d['phone']) ?></td>
        <td>
          <span style="background:#EDE9FE;color:#7C3AED;padding:3px 10px;border-radius:20px;font-size:.8rem;font-weight:700">
            <?= $d['active_orders'] ?> đơn
          </span>
        </td>
        <td><?= number_format($d['total_weight'],1) ?> kg</td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- 4. Đơn chờ duyệt quá lâu -->
<?php if(!empty($pending_late)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #F97316">
  <div class="section-title" style="color:#F97316">
    <i class="bi bi-hourglass-split me-1"></i> Đơn chờ duyệt quá lâu (> 30 phút)
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Hàng hóa</th><th>Khách hàng</th><th>Thời gian chờ</th><th></th></tr></thead>
      <tbody>
      <?php foreach($pending_late as $o):
        $hours = floor($o['wait_minutes']/60);
        $mins  = $o['wait_minutes'] % 60;
        $time_str = $hours > 0 ? "{$hours}h {$mins}p" : "{$mins} phút";
      ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong></td>
        <td><?= htmlspecialchars($o['cargo_name']) ?></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><span style="color:#F97316;font-weight:700"><?= $time_str ?></span></td>
        <td>
          <a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 10px;font-size:.78rem">
            Duyệt ngay
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php if($total_alerts === 0): ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-shield-check" style="font-size:3rem;color:#16A34A"></i>
  <h5 class="mt-3" style="color:#16A34A">Hệ thống hoạt động bình thường</h5>
  <p class="text-muted">Không có cảnh báo nào cần xử lý</p>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'app/views/layouts/coordinator.php';