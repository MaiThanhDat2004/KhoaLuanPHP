<?php
$page_title  = 'Gợi ý phân công';
$active_menu = 'suggest';
ob_start();
?>

<?php if($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Gợi ý phân công thông minh</h4>
    <p>Hệ thống tự động đề xuất tài xế và xe phù hợp cho từng đơn</p>
  </div>
  <div style="display:flex;gap:10px;font-size:.82rem;align-items:center">
    <span style="background:#DCFCE7;color:#15803D;padding:4px 10px;border-radius:20px">
      <i class="bi bi-people me-1"></i><?= count($free_drivers) ?> tài xế khả dụng
    </span>
    <span style="background:#DBEAFE;color:#1E40AF;padding:4px 10px;border-radius:20px">
      <i class="bi bi-truck me-1"></i><?= count($available_vehicles) ?> xe sẵn sàng
    </span>
  </div>
</div>

<?php if(empty($approved_orders)): ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-check2-all" style="font-size:3rem;color:#d1d5db"></i>
  <p class="mt-3 text-muted">Không có đơn nào chờ phân công</p>
</div>
<?php else: ?>

<!-- Thống kê nhanh -->
<div class="row g-3 mb-4">
  <?php
  $can_assign   = count(array_filter($suggestions, fn($s)=>$s['suggestion']===true));
  $cannot_assign= count(array_filter($suggestions, fn($s)=>$s['suggestion']===null));
  $urgent       = count(array_filter($suggestions, fn($s)=>($s['wait']??0)>60));
  ?>
  <div class="col-md-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $can_assign ?></h3><p>Có thể phân công ngay</p></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEE2E2"><i class="bi bi-x-circle" style="color:#DC2626"></i></div>
      <div><h3><?= $cannot_assign ?></h3><p>Chưa thể phân công</p></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-exclamation-triangle" style="color:#D97706"></i></div>
      <div><h3><?= $urgent ?></h3><p>Chờ quá 60 phút</p></div>
    </div>
  </div>
</div>

<!-- Danh sách gợi ý -->
<?php foreach($suggestions as $s):
  $o    = $s['order'];
  $wait = $s['wait'];
  $wait_color = $wait > 60 ? '#DC2626' : ($wait > 30 ? '#D97706' : '#16A34A');
  $wait_bg    = $wait > 60 ? '#FEF2F2' : ($wait > 30 ? '#FFFBEB' : '#F0FDF4');
?>
<div class="card-custom mb-3" style="border-left:4px solid <?= $s['suggestion'] ? '#16A34A' : '#DC2626' ?>">
  <div class="row g-3 align-items-center">

    <!-- Thông tin đơn -->
    <div class="col-md-4">
      <div class="d-flex align-items-center gap-2 mb-2">
        <strong style="color:var(--navy);font-size:1rem">#<?= $o['id'] ?></strong>
        <span style="background:<?= $wait_bg ?>;color:<?= $wait_color ?>;padding:2px 8px;border-radius:20px;font-size:.75rem;font-weight:600">
          <i class="bi bi-clock me-1"></i><?= $wait ?> phút
        </span>
        <?php if($wait>60): ?>
          <span style="background:#FEE2E2;color:#DC2626;padding:2px 8px;border-radius:20px;font-size:.72rem;font-weight:600">⚠️ Khẩn</span>
        <?php endif; ?>
      </div>
      <div style="font-size:.85rem">
        <div class="fw-bold"><?= htmlspecialchars($o['cargo_name']) ?></div>
        <div class="text-muted"><?= $o['cargo_weight'] ?>kg · <?= htmlspecialchars($o['vehicle_type_name']) ?></div>
        <div class="text-muted" style="font-size:.78rem;margin-top:4px">
          <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars(substr($o['delivery_address'],0,45)) ?>...
        </div>
      </div>
    </div>

    <!-- Mũi tên -->
    <div class="col-md-1 text-center" style="font-size:1.5rem;color:#d1d5db">→</div>

    <!-- Gợi ý -->
    <div class="col-md-4">
      <?php if($s['suggestion']): ?>
        <div style="background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:12px;padding:12px">
          <div style="font-size:.72rem;color:#16A34A;font-weight:700;margin-bottom:6px">
            <i class="bi bi-lightbulb me-1"></i>GỢI Ý HỆ THỐNG
          </div>
          <div style="font-size:.85rem">
            <div class="fw-bold"><i class="bi bi-person me-1"></i><?= htmlspecialchars($s['driver']['full_name']) ?></div>
            <div class="text-muted"><?= htmlspecialchars($s['driver']['phone']) ?></div>
            <div class="fw-bold mt-1"><i class="bi bi-truck me-1"></i><?= htmlspecialchars($s['vehicle']['license_plate']) ?></div>
            <div class="text-muted"><?= htmlspecialchars($s['vehicle']['type_name']) ?> (≤<?= number_format($s['vehicle']['max_weight']) ?>kg)</div>
          </div>
          <div style="font-size:.75rem;color:#6b7280;margin-top:6px">
            <i class="bi bi-info-circle me-1"></i><?= htmlspecialchars($s['reason']) ?>
          </div>
        </div>
      <?php else: ?>
        <div style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:12px;padding:12px">
          <div style="font-size:.72rem;color:#DC2626;font-weight:700;margin-bottom:6px">
            <i class="bi bi-x-circle me-1"></i>KHÔNG THỂ PHÂN CÔNG
          </div>
          <div style="font-size:.85rem;color:#DC2626"><?= htmlspecialchars($s['reason']) ?></div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Hành động -->
    <div class="col-md-3 text-end">
      <?php if($s['suggestion']): ?>
      <form method="POST" action="index.php?page=coordinator_suggest">
        <input type="hidden" name="act" value="assign_suggest">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <input type="hidden" name="driver_id" value="<?= $s['driver']['id'] ?>">
        <input type="hidden" name="vehicle_id" value="<?= $s['vehicle']['id'] ?>">
        <button type="submit" class="btn-green mb-2" style="width:100%;justify-content:center">
          <i class="bi bi-check-lg"></i> Áp dụng gợi ý
        </button>
      </form>
      <?php endif; ?>
      <a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>"
         class="btn-navy" style="width:100%;justify-content:center;display:flex;align-items:center;gap:6px;font-size:.85rem;padding:7px">
        <i class="bi bi-pencil"></i> Phân công thủ công
      </a>
    </div>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'app/views/layouts/coordinator.php';