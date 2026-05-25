<?php
$sl_map=['pending'=>['Chờ duyệt','s-pending'],'approved'=>['Đã duyệt','s-approved'],'rejected'=>['Từ chối','s-rejected'],'assigned'=>['Đã phân công','s-assigned'],'picked_up'=>['Đã nhận hàng','s-picked_up'],'in_transit'=>['Đang vận chuyển','s-in_transit'],'delivered'=>['Đã giao','s-delivered'],'failed'=>['Thất bại','s-failed']];
$page_title  = 'Điều phối';
$active_menu = match(true) {
    $action==='orders' && ($filter_status??'')==='pending' => 'pending',
    $action==='orders' || $action==='order_detail'         => 'orders',
    $action==='suggest_route'                              => 'suggest_route',
    $action==='map'                                        => 'map',
    default                                                => 'dashboard',
};
ob_start();
?>

<?php if($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if($action==='dashboard'): ?>
<div class="page-header"><h4>Tổng quan điều phối</h4><p>Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?>!</p></div>
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <a href="index.php?page=coordinator_dashboard&action=orders&status=pending" class="stat-card" style="text-decoration:none">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-hourglass-split" style="color:#D97706"></i></div>
      <div><h3><?= $stats['pending'] ?></h3><p>Chờ duyệt</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=coordinator_dashboard&action=orders&status=approved" class="stat-card" style="text-decoration:none">
      <div class="stat-icon" style="background:#DBEAFE"><i class="bi bi-check2-circle" style="color:#2563EB"></i></div>
      <div><h3><?= $stats['approved'] ?></h3><p>Đã duyệt</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=coordinator_dashboard&action=orders&status=in_transit" class="stat-card" style="text-decoration:none">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-truck" style="color:var(--orange)"></i></div>
      <div><h3><?= $stats['transit'] ?></h3><p>Đang vận chuyển</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=coordinator_dashboard&action=orders&status=delivered" class="stat-card" style="text-decoration:none">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $stats['delivered'] ?></h3><p>Đã giao</p></div>
    </a>
  </div>
</div>

<?php
$pending_orders  = array_filter($orders, fn($o)=>$o['status']==='pending');
$approved_orders = array_filter($orders, fn($o)=>$o['status']==='approved');
$transit_orders  = array_filter($orders, fn($o)=>in_array($o['status'],['assigned','picked_up','in_transit']));
?>

<?php if(!empty($pending_orders)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #D97706">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)"><i class="bi bi-hourglass-split me-2 text-warning"></i>Đơn chờ duyệt (<?= count($pending_orders) ?>)</strong>
    <a href="index.php?page=coordinator_dashboard&action=orders&status=pending" style="font-size:.83rem;color:var(--orange);text-decoration:none">Xem tất cả →</a>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Hàng hóa</th><th>Loại xe</th><th>Phí</th><th>Thời gian chờ</th><th></th></tr></thead>
      <tbody>
      <?php foreach(array_slice($pending_orders,0,5) as $o):
        $wait = round((time()-strtotime($o['created_at']))/60);
        $wait_color = $wait > 60 ? '#DC2626' : ($wait > 30 ? '#D97706' : '#16A34A');
      ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong></td>
        <td><?= htmlspecialchars($o['customer_name']) ?>
          <?php if($o['is_restricted']): ?><span style="background:#FEE2E2;color:#991B1B;padding:2px 6px;border-radius:6px;font-size:.7rem;margin-left:4px">Hạn chế</span><?php endif; ?>
        </td>
        <td><?= htmlspecialchars($o['cargo_name']) ?> <span class="text-muted">(<?= $o['cargo_weight'] ?>kg)</span></td>
        <td><?= htmlspecialchars($o['vehicle_type_name']) ?></td>
        <td style="color:var(--orange);font-weight:600"><?= number_format($o['total_amount']) ?>đ</td>
        <td><span style="color:<?= $wait_color ?>;font-weight:600;font-size:.82rem"><i class="bi bi-clock me-1"></i><?= $wait ?> phút</span></td>
        <td><a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 12px;font-size:.78rem">Xử lý</a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php if(!empty($approved_orders)): ?>
<div class="card-custom mb-3" style="border-left:4px solid #2563EB">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)"><i class="bi bi-check2-circle me-2" style="color:#2563EB"></i>Đã duyệt — chờ phân công (<?= count($approved_orders) ?>)</strong>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Hàng hóa</th><th>Loại xe</th><th>Phí</th><th></th></tr></thead>
      <tbody>
      <?php foreach(array_slice($approved_orders,0,5) as $o): ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><?= htmlspecialchars($o['cargo_name']) ?> <span class="text-muted">(<?= $o['cargo_weight'] ?>kg)</span></td>
        <td><?= htmlspecialchars($o['vehicle_type_name']) ?></td>
        <td style="color:var(--orange);font-weight:600"><?= number_format($o['total_amount']) ?>đ</td>
        <td><a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 12px;font-size:.78rem">Phân công</a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php if(!empty($transit_orders)): ?>
<div class="card-custom mb-3" style="border-left:4px solid var(--orange)">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)"><i class="bi bi-truck me-2" style="color:var(--orange)"></i>Đang vận chuyển (<?= count($transit_orders) ?>)</strong>
    <a href="index.php?page=coordinator_dashboard&action=orders&status=in_transit" style="font-size:.83rem;color:var(--orange);text-decoration:none">Xem tất cả →</a>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tài xế</th><th>Trạng thái</th><th>Phí</th><th></th></tr></thead>
      <tbody>
      <?php foreach(array_slice($transit_orders,0,5) as $o):
        [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
      ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><?= htmlspecialchars($o['driver_name']??'—') ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= $lb ?></span></td>
        <td style="color:var(--orange);font-weight:600"><?= number_format($o['total_amount']) ?>đ</td>
        <td><a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-navy" style="padding:5px 12px;font-size:.78rem">Theo dõi</a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php if(empty($pending_orders) && empty($approved_orders) && empty($transit_orders)): ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-check2-all" style="font-size:3rem;color:#d1d5db"></i>
  <p class="mt-3 text-muted">Không có đơn hàng nào cần xử lý</p>
</div>
<?php endif; ?>

<?php elseif($action==='orders'): ?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div><h4>Tất cả đơn hàng</h4><p><?= count($orders) ?> đơn</p></div>
</div>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-2 align-items-end">
    <input type="hidden" name="page" value="coordinator_dashboard">
    <input type="hidden" name="action" value="orders">
    <div class="col-md-4">
      <input type="text" name="search" class="form-control" placeholder="Tìm khách hàng, địa chỉ, hàng hóa..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Tất cả trạng thái</option>
        <?php foreach($sl_map as $v=>[$l,$c]): ?>
          <option value="<?= $v ?>" <?= ($filter_status??'')===$v?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn-orange"><i class="bi bi-search"></i> Tìm</button>
      <a href="index.php?page=coordinator_dashboard&action=orders" class="btn-navy ms-1">Xóa lọc</a>
    </div>
  </form>
</div>
<div class="card-custom">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Hàng hóa</th><th>Điểm giao</th><th>Loại xe</th><th>Tài xế</th><th>Trạng thái</th><th>Phí</th><th></th></tr></thead>
      <tbody>
      <?php if(empty($orders)): ?>
        <tr><td colspan="9" class="text-center text-muted py-4">Không có đơn hàng nào</td></tr>
      <?php else: ?>
      <?php foreach($orders as $o):
        [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
      ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong><div style="font-size:.72rem;color:#9ca3af"><?= date('d/m/Y',strtotime($o['created_at'])) ?></div></td>
        <td><?= htmlspecialchars($o['customer_name']) ?>
          <?php if($o['is_restricted']): ?><div style="background:#FEE2E2;color:#991B1B;padding:1px 6px;border-radius:6px;font-size:.68rem;display:inline-block">Hạn chế</div><?php endif; ?>
        </td>
        <td><?= htmlspecialchars($o['cargo_name']) ?><div style="font-size:.72rem;color:#9ca3af"><?= $o['cargo_weight'] ?>kg</div></td>
        <td style="max-width:130px;font-size:.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($o['delivery_address']) ?></td>
        <td style="font-size:.82rem"><?= htmlspecialchars($o['vehicle_type_name']) ?></td>
        <td style="font-size:.82rem"><?= $o['driver_name'] ? htmlspecialchars($o['driver_name']) : '<span class="text-muted">Chưa phân công</span>' ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= $lb ?></span></td>
        <td style="color:var(--orange);font-weight:600;white-space:nowrap"><?= number_format($o['total_amount']) ?>đ</td>
        <td><a href="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 10px;font-size:.78rem">Chi tiết</a></td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif($action==='order_detail' && $order_detail):
  $o=$order_detail;
  [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
?>
<div class="page-header d-flex justify-content-between align-items-center">
  <div><h4>Đơn #<?= $o['id'] ?> <span class="badge-status <?= $cls ?> ms-2"><?= $lb ?></span></h4>
  <p>Tạo <?= date('d/m/Y H:i',strtotime($o['created_at'])) ?></p></div>
  <a href="index.php?page=coordinator_dashboard&action=orders" class="btn-navy"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>
<div class="row g-3">
  <div class="col-md-7">
    <div class="card-custom mb-3">
      <div class="section-title">Thông tin đơn hàng</div>
      <div class="row g-2" style="font-size:.87rem">
        <div class="col-6"><span class="text-muted">Khách hàng</span>
          <div class="fw-bold"><?= htmlspecialchars($o['customer_name']) ?>
            <?php if($o['is_restricted']): ?><span style="background:#FEE2E2;color:#991B1B;padding:2px 6px;border-radius:6px;font-size:.7rem;margin-left:4px">Hạn chế</span><?php endif; ?>
          </div>
          <div style="font-size:.75rem;color:#9ca3af"><?= htmlspecialchars($o['customer_phone']??'') ?></div>
        </div>
        <div class="col-6"><span class="text-muted">Hàng hóa</span><div class="fw-bold"><?= htmlspecialchars($o['cargo_name']) ?> — <?= $o['cargo_weight'] ?>kg</div></div>
        <div class="col-6"><span class="text-muted">Loại xe yêu cầu</span><div class="fw-bold"><?= htmlspecialchars($o['vehicle_type_name']) ?></div></div>
        <div class="col-6"><span class="text-muted">Quãng đường / Phí</span><div class="fw-bold"><?= number_format($o['distance_km'],1) ?>km — <span style="color:var(--orange)"><?= number_format($o['total_amount']) ?>đ</span></div></div>
        <div class="col-12"><span class="text-muted">Điểm nhận</span><div><?= htmlspecialchars($o['pickup_address']) ?></div></div>
        <div class="col-12"><span class="text-muted">Điểm giao</span><div><?= htmlspecialchars($o['delivery_address']) ?></div></div>
        <?php if($o['cargo_note']): ?><div class="col-12"><span class="text-muted">Ghi chú</span><div><?= htmlspecialchars($o['cargo_note']) ?></div></div><?php endif; ?>
      </div>
    </div>
    <div class="card-custom mb-3">
      <div class="section-title">Lộ trình</div>
      <div id="detail-map"></div>
    </div>
    <?php if(!empty($incidents)): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Sự cố ghi nhận</div>
      <?php foreach($incidents as $inc):
        $it=['delivery_failed'=>'Giao thất bại','customer_absent'=>'Khách vắng mặt','cargo_damaged'=>'Hàng hư hỏng','other'=>'Khác'];
      ?>
      <div class="alert alert-warning mb-2" style="font-size:.85rem">
        <strong><?= $it[$inc['type']]??$inc['type'] ?></strong> — <?= htmlspecialchars($inc['description']) ?>
        <div style="font-size:.75rem;color:#9ca3af"><?= date('d/m/Y H:i',strtotime($inc['created_at'])) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-md-5">
    <?php if($o['status']==='pending'): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Xử lý đơn</div>
      <?php if($o['is_restricted']): ?>
        <div class="alert alert-danger mb-3" style="font-size:.83rem"><i class="bi bi-exclamation-triangle me-2"></i>Khách hàng đang bị hạn chế. Cân nhắc trước khi duyệt.</div>
      <?php endif; ?>
      <div class="d-flex gap-2">
        <form method="POST" action="index.php?page=coordinator_dashboard">
          <input type="hidden" name="act" value="approve">
          <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
          <button type="submit" class="btn-green"><i class="bi bi-check-lg"></i> Duyệt đơn</button>
        </form>
        <button class="btn-red" onclick="document.getElementById('reject-modal').classList.add('show')">
          <i class="bi bi-x-lg"></i> Từ chối
        </button>
      </div>
    </div>
    <?php endif; ?>

    <?php if($o['status']==='approved'): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Phân công vận chuyển</div>
      <form method="POST" action="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>">
        <input type="hidden" name="act" value="assign">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Tài xế <span class="text-danger">*</span></label>
          <select name="driver_id" class="form-select" required>
            <option value="">-- Chọn tài xế --</option>
            <?php foreach($drivers as $d):
              $status_label = $d['active_orders'] > 0 ? '🟡 Đang có '.$d['active_orders'].' đơn' : '🟢 Rảnh';
            ?>
              <option value="<?= $d['id'] ?>">
                <?= htmlspecialchars($d['full_name']) ?> — <?= $d['phone'] ?> | <?= $status_label ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Phương tiện <span class="text-danger">*</span></label>
          <select name="vehicle_id" class="form-select" required>
            <option value="">-- Chọn xe --</option>
            <?php foreach($vehicles_available as $v):
              $overweight = $v['max_weight'] < $o['cargo_weight'];
              $inuse_label = $v['status'] === 'in_use' ? ' 🟡 Đang chạy' : ' 🟢 Sẵn sàng';
            ?>
              <option value="<?= $v['id'] ?>" <?= $overweight?'disabled':'' ?>>
                <?= htmlspecialchars($v['license_plate']) ?> — <?= htmlspecialchars($v['type_name']) ?> (≤<?= number_format($v['max_weight']) ?>kg)<?= $inuse_label ?><?= $overweight?' [Vượt tải]':'' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Ghi chú phân công</label>
          <textarea name="note" class="form-control" rows="2" placeholder="Lưu ý cho tài xế..."></textarea>
        </div>
        <button type="submit" class="btn-orange w-100" style="justify-content:center">
          <i class="bi bi-person-check"></i> Phân công
        </button>
      </form>
    </div>
    <?php endif; ?>

    <?php if($o['driver_name']): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Tài xế phụ trách</div>
      <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700"><?= mb_substr($o['driver_name'],0,1) ?></div>
        <div>
          <div class="fw-bold"><?= htmlspecialchars($o['driver_name']) ?></div>
          <div style="font-size:.82rem;color:#6b7280"><?= htmlspecialchars($o['driver_phone']??'') ?></div>
          <div style="font-size:.78rem;color:#9ca3af"><?= htmlspecialchars($o['license_plate']??'') ?> — <?= htmlspecialchars($o['assigned_vehicle_type']??'') ?></div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if($o['driver_name']): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Ghi nhận sự cố</div>
      <form method="POST" action="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>">
        <input type="hidden" name="act" value="report_incident">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <div class="mb-2">
          <select name="incident_type" class="form-select">
            <option value="delivery_failed">Giao hàng không thành công</option>
            <option value="customer_absent">Khách hàng không có mặt</option>
            <option value="cargo_damaged">Hàng hóa bị hư hỏng</option>
            <option value="other">Khác</option>
          </select>
        </div>
        <div class="mb-2">
          <textarea name="description" class="form-control" rows="2" placeholder="Mô tả sự cố..."></textarea>
        </div>
        <button type="submit" class="btn-red w-100" style="justify-content:center"><i class="bi bi-exclamation-triangle"></i> Ghi nhận sự cố</button>
      </form>
    </div>
    <?php endif; ?>

    <?php if(!$o['is_restricted'] && in_array($o['status'],['failed','delivered'])): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Hạn chế khách hàng</div>
      <form method="POST" action="index.php?page=coordinator_dashboard&action=order_detail&id=<?= $o['id'] ?>">
        <input type="hidden" name="act" value="restrict_customer">
        <input type="hidden" name="customer_id" value="<?= $o['customer_id'] ?>">
        <div class="mb-2">
          <input type="text" name="reason" class="form-control" placeholder="Lý do hạn chế..." required>
        </div>
        <button type="submit" class="btn-red w-100" style="justify-content:center" onclick="return confirm('Hạn chế khách hàng này?')">
          <i class="bi bi-slash-circle"></i> Hạn chế tài khoản
        </button>
      </form>
    </div>
    <?php endif; ?>

    <?php if(!empty($status_logs)): ?>
    <div class="card-custom">
      <div class="section-title">Lịch sử trạng thái</div>
      <div class="timeline">
        <?php foreach($status_logs as $log):
          [$lb2]=$sl_map[$log['new_status']]??[$log['new_status']];
        ?>
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="time"><?= date('d/m/Y H:i',strtotime($log['created_at'])) ?> — <?= htmlspecialchars($log['full_name']) ?></div>
          <div class="content"><?= $lb2 ?><?php if($log['note']): ?> <span class="text-muted">— <?= htmlspecialchars($log['note']) ?></span><?php endif; ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php elseif($action==='suggest_route'): ?>
<div class="page-header">
  <h4>Đề xuất lộ trình tối ưu</h4>
  <p>Thuật toán heuristic + tuyến thực tế OSRM</p>
</div>

<?php $active_tab = $_GET['tab'] ?? 'suggest'; ?>

<div style="display:flex;gap:0;border-bottom:2px solid #e5e7eb;margin-bottom:20px">
  <a href="?page=coordinator_dashboard&action=suggest_route&tab=suggest<?= isset($_GET['driver_id'])? '&driver_id='.$_GET['driver_id']:'' ?><?= isset($_GET['optimize_by'])? '&optimize_by='.$_GET['optimize_by']:'' ?>"
    style="padding:10px 22px;font-size:.88rem;font-weight:600;text-decoration:none;border-bottom:3px solid <?= $active_tab==='suggest'?'var(--orange)':'transparent' ?>;color:<?= $active_tab==='suggest'?'var(--orange)':'#6b7280' ?>;margin-bottom:-2px;display:flex;align-items:center;gap:6px">
    <i class="bi bi-signpost-split"></i> Đề xuất lộ trình
  </a>
  <a href="?page=coordinator_dashboard&action=suggest_route&tab=compare<?= isset($_GET['driver_id'])? '&driver_id='.$_GET['driver_id']:'' ?><?= isset($_GET['optimize_by'])? '&optimize_by='.$_GET['optimize_by']:'' ?>"
    style="padding:10px 22px;font-size:.88rem;font-weight:600;text-decoration:none;border-bottom:3px solid <?= $active_tab==='compare'?'var(--orange)':'transparent' ?>;color:<?= $active_tab==='compare'?'var(--orange)':'#6b7280' ?>;margin-bottom:-2px;display:flex;align-items:center;gap:6px">
    <i class="bi bi-bar-chart-steps"></i> So sánh phương án A vs B
    <?php if(!empty($recommendation)): ?>
      <span style="background:#dcfce7;color:#15803d;padding:1px 7px;border-radius:20px;font-size:.7rem;font-weight:700">Có kết quả</span>
    <?php endif; ?>
  </a>
</div>

<style>
.optimize-mode-card{border:1.5px solid #e5e7eb;background:#fff;border-radius:10px;padding:10px;cursor:pointer;text-align:center;font-size:.83rem;transition:all .2s;user-select:none;}
.optimize-mode-card:hover{transform:translateY(-1px);}
.optimize-mode-card.active{box-shadow:0 0 0 3px rgba(249,115,22,.08);}
.route-ab-card{border-radius:12px;padding:14px 16px;margin-bottom:8px;display:flex;align-items:flex-start;gap:10px;border:1.5px solid #e5e7eb;background:#fff;transition:all .15s;}
.route-ab-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0;margin-top:2px;}
.compare-table th{font-size:.78rem;color:#6b7280;font-weight:600;padding:6px 10px;}
.compare-table td{font-size:.85rem;padding:6px 10px;vertical-align:middle;}
.recommend-banner{border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1.5px solid #86efac;margin-bottom:16px;}
.metric-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;}
@media(max-width:768px){.metric-grid{grid-template-columns:repeat(2,1fr);}}
.metric-card{background:#fff;border:1.5px solid #e5e7eb;border-radius:10px;padding:12px 14px;}
.metric-label{font-size:.72rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.3px;margin-bottom:4px;}
.metric-value{font-size:1.25rem;font-weight:700;color:#1A3C5E;line-height:1.2;}
.metric-value small{font-size:.72rem;font-weight:500;color:#6b7280;}
.metric-sub{font-size:.7rem;color:#9ca3af;margin-top:3px;}
.compare-3col th,.compare-3col td{font-size:.78rem;padding:7px 8px;vertical-align:middle;}
.compare-3col th{color:#6b7280;font-weight:600;text-align:center;}
.compare-3col td.label{color:#6b7280;text-align:left;font-weight:500;}
.compare-3col td.val{text-align:center;font-weight:700;}
.compare-3col td.val.best{color:#16A34A;}
.compare-3col td.val.worst{color:#DC2626;}
</style>

<?php if($active_tab === 'suggest'): ?>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-3 align-items-end">
    <input type="hidden" name="page" value="coordinator_dashboard">
    <input type="hidden" name="action" value="suggest_route">
    <input type="hidden" name="tab" value="suggest">
    <div class="col-md-4">
      <label class="form-label fw-semibold">Tài xế</label>
      <select name="driver_id" class="form-select">
        <option value="">-- Chọn tài xế --</option>
        <?php foreach($drivers as $d): ?>
          <option value="<?= $d['id'] ?>" <?= ($_GET['driver_id']??'')==$d['id']?'selected':'' ?>>
            <?= htmlspecialchars($d['full_name']) ?>
            <?= $d['active_orders']>0 ? ' ('.$d['active_orders'].' đơn đang chạy)' : ' (Rảnh)' ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-5">
      <label class="form-label fw-semibold">Chế độ tối ưu</label>
      <div class="d-flex gap-2">
        <?php
        $modes = [
          'distance' => ['bi-geo-alt', 'Khoảng cách', '#1A3C5E', '#EFF6FF'],
          'time'     => ['bi-clock', 'Thời gian', '#D97706', '#FEF3C7'],
          'cost'     => ['bi-cash-coin', 'Chi phí', '#16A34A', '#DCFCE7'],
        ];
        foreach($modes as $val=>[$icon,$label,$color,$bg]):
          $isActive=($optimize_by===$val);
        ?>
        <label class="optimize-mode-card <?= $isActive?'active':'' ?>"
          data-mode="<?= $val ?>" data-color="<?= $color ?>" data-bg="<?= $bg ?>"
          style="flex:1;border:<?= $isActive?"2px solid $color":"1.5px solid #e5e7eb" ?>;background:<?= $isActive?$bg:'#fff' ?>;">
          <input type="radio" name="optimize_by" value="<?= $val ?>" <?= $isActive?'checked':'' ?> style="display:none">
          <i class="bi <?= $icon ?> d-block mb-1" style="font-size:1.1rem;color:<?= $color ?>"></i>
          <strong style="font-size:.78rem"><?= $label ?></strong>
        </label>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn-orange w-100" style="justify-content:center">
        <i class="bi bi-signpost-split"></i> Tính lộ trình
      </button>
    </div>
  </form>
</div>

<?php if(!empty($route_suggestion) && isset($_GET['driver_id']) && $_GET['driver_id']): ?>

<?php if(!empty($metrics_current)):
  $m = $metrics_current;
  $mode_color = ['distance'=>'#1A3C5E','time'=>'#D97706','cost'=>'#16A34A'][$optimize_by] ?? '#1A3C5E';
  $mode_label = ['distance'=>'Khoảng cách','time'=>'Thời gian','cost'=>'Chi phí'][$optimize_by] ?? '';
?>
<div class="metric-grid mb-3">
  <div class="metric-card" style="border-left:3px solid <?= $mode_color ?>">
    <div class="metric-label"><i class="bi bi-signpost-2 me-1"></i>Tổng quãng đường</div>
    <div class="metric-value"><?= number_format($m['distance_km'],1) ?> <small>km</small></div>
  </div>
  <div class="metric-card" style="border-left:3px solid #D97706">
    <div class="metric-label"><i class="bi bi-clock me-1"></i>Thời gian ước tính</div>
    <div class="metric-value"><?= $m['time_min'] ?> <small>phút</small></div>
    <div class="metric-sub">Di chuyển <?= $m['travel_min'] ?>' + dừng <?= $m['handle_min'] ?>'</div>
  </div>
  <div class="metric-card" style="border-left:3px solid #DC2626">
    <div class="metric-label"><i class="bi bi-fuel-pump me-1"></i>Chi phí vận hành</div>
    <div class="metric-value"><?= number_format($m['cost_vnd']) ?> <small>đ</small></div>
  </div>
  <div class="metric-card" style="border-left:3px solid #16A34A">
    <div class="metric-label"><i class="bi bi-graph-up-arrow me-1"></i>Lợi nhuận</div>
    <div class="metric-value" style="color:<?= $m['profit_vnd']>=0?'#15803d':'#DC2626' ?>">
      <?= number_format($m['profit_vnd']) ?> <small>đ</small>
    </div>
    <div class="metric-sub">Doanh thu <?= number_format($m['revenue_vnd']) ?>đ</div>
  </div>
</div>
<?php if(!empty($route_settings)): ?>
<div class="mb-3" style="font-size:.72rem;color:#9ca3af">
  <i class="bi bi-info-circle me-1"></i>
  Giả định: tốc độ <?= (int)$route_settings['avg_speed_kmh'] ?> km/h ·
  chi phí <?= number_format($route_settings['cost_per_km']) ?>đ/km ·
  dừng <?= (int)$route_settings['handle_min_per_stop'] ?>'/điểm
  (cấu hình trong Cài đặt)
</div>
<?php endif; ?>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card-custom">
      <div class="section-title">
        Thứ tự giao hàng đề xuất
        <span style="font-size:.75rem;font-weight:400;color:#6b7280;margin-left:4px">
          <?php
          $mode_labels = [
            'distance' => '(tối ưu quãng đường)',
            'time'     => '(tối ưu thời gian)',
            'cost'     => '(tối ưu lợi nhuận)',
          ];
          echo $mode_labels[$optimize_by] ?? '';
          ?>
        </span>
      </div>

      <?php if(!empty($route_start)): ?>
      <div class="route-ab-card" style="background:#f8fafc;border-color:#cbd5e1">
        <div class="route-ab-badge" style="background:#1A3C5E;color:#fff">S</div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.88rem">Điểm bắt đầu</div>
          <div style="font-size:.75rem;color:#6b7280"><?= htmlspecialchars($route_start['label'] ?? 'Điểm xuất phát') ?></div>
        </div>
      </div>
      <?php endif; ?>

      <?php foreach($route_suggestion as $idx => $r): ?>
      <div class="route-ab-card">
        <div class="route-ab-badge" style="background:#FFF7ED;color:var(--orange)"><?= $idx+1 ?></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.88rem">#<?= $r['id'] ?> — <?= htmlspecialchars($r['cargo_name']) ?></div>
          <div style="font-size:.75rem;color:#9ca3af;margin-top:2px">
            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars(mb_substr($r['delivery_address'],0,60)) ?>
          </div>
          <div style="font-size:.75rem;color:var(--orange);margin-top:2px">
            <i class="bi bi-cash me-1"></i><?= number_format($r['estimated_fee']) ?>đ
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card-custom">
      <div class="section-title">Bản đồ lộ trình đề xuất</div>
      <div id="route-map"></div>
    </div>
  </div>
</div>
<?php elseif(isset($_GET['driver_id']) && $_GET['driver_id']): ?>
  <div class="card-custom text-center py-5">
    <i class="bi bi-inbox" style="font-size:2.5rem;color:#d1d5db"></i>
    <p class="mt-3 text-muted">Tài xế này không có đơn hàng nào đang chạy.</p>
  </div>
<?php else: ?>
  <div class="card-custom text-center py-5">
    <i class="bi bi-signpost-split" style="font-size:2.5rem;color:#d1d5db"></i>
    <p class="mt-3 text-muted">Chọn tài xế và nhấn <strong>Tính lộ trình</strong> để xem đề xuất.</p>
  </div>
<?php endif; ?>
<?php endif; ?>

<?php if($active_tab === 'compare'): ?>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-3 align-items-end">
    <input type="hidden" name="page" value="coordinator_dashboard">
    <input type="hidden" name="action" value="suggest_route">
    <input type="hidden" name="tab" value="compare">
    <div class="col-md-5">
      <label class="form-label fw-semibold">Chọn tài xế để so sánh phương án</label>
      <select name="driver_id" class="form-select">
        <option value="">-- Chọn tài xế --</option>
        <?php foreach($drivers as $d): ?>
          <option value="<?= $d['id'] ?>" <?= ($_GET['driver_id']??'')==$d['id']?'selected':'' ?>>
            <?= htmlspecialchars($d['full_name']) ?>
            <?= $d['active_orders']>0 ? ' ('.$d['active_orders'].' đơn đang chạy)' : ' (Rảnh)' ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn-orange w-100" style="justify-content:center">
        <i class="bi bi-bar-chart-steps"></i> So sánh
      </button>
    </div>
  </form>
</div>

<?php if(!empty($route_a) && count($route_a) > 0): ?>
<?php if(!empty($recommendation)): ?>
<div class="recommend-banner">
  <div style="font-size:1.6rem">🏆</div>
  <div>
    <div style="font-weight:700;color:#15803d;font-size:.95rem">Hệ thống khuyến nghị: Phương án <?= ['distance'=>'Khoảng cách','time'=>'Thời gian','cost'=>'Chi phí'][$recommendation] ?? $recommendation ?></div>
    <div style="font-size:.83rem;color:#166534"><?= htmlspecialchars($recommendation_reason) ?></div>
  </div>
</div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card-custom mb-3">
      <div class="section-title">So sánh 3 phương án</div>
      <?php
        // Tìm best/worst cho mỗi metric (min cho km/time/cost, max cho revenue/profit)
        $mk = array_keys($metrics_by_mode);
        $cmp = function($key, $maximize=false) use ($metrics_by_mode, $mk) {
          $best = $mk[0]; $worst = $mk[0];
          foreach ($mk as $m) {
            if ($maximize) {
              if ($metrics_by_mode[$m][$key] > $metrics_by_mode[$best][$key])  $best  = $m;
              if ($metrics_by_mode[$m][$key] < $metrics_by_mode[$worst][$key]) $worst = $m;
            } else {
              if ($metrics_by_mode[$m][$key] < $metrics_by_mode[$best][$key])  $best  = $m;
              if ($metrics_by_mode[$m][$key] > $metrics_by_mode[$worst][$key]) $worst = $m;
            }
          }
          return [$best, $worst];
        };
        [$best_km,  $worst_km]  = $cmp('distance_km', false);
        [$best_t,   $worst_t]   = $cmp('time_min',    false);
        [$best_c,   $worst_c]   = $cmp('cost_vnd',    false);
        [$best_rev, $worst_rev] = $cmp('revenue_vnd', true);
        [$best_pf,  $worst_pf]  = $cmp('profit_vnd',  true);
        $cls = function($mode, $best, $worst) use ($metrics_by_mode) {
          if (count(array_unique(array_column($metrics_by_mode, 'distance_km'))) === 1) return '';
          if ($mode === $best)  return 'best';
          if ($mode === $worst) return 'worst';
          return '';
        };
      ?>
      <table class="compare-3col w-100">
        <thead>
          <tr style="border-bottom:1.5px solid #f3f4f6">
            <th class="text-start">Chỉ số</th>
            <th style="color:#1A3C5E">🅐 Khoảng cách</th>
            <th style="color:#D97706">🅑 Thời gian</th>
            <th style="color:#16A34A">🅒 Chi phí</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom:1px solid #f9fafb">
            <td class="label">Tổng quãng đường</td>
            <?php foreach(['distance','time','cost'] as $m): ?>
              <td class="val <?= $cls($m,$best_km,$worst_km) ?>">
                <?= number_format($metrics_by_mode[$m]['distance_km'],1) ?> km
                <?= $m===$best_km && $best_km!==$worst_km ? ' ✓' : '' ?>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr style="border-bottom:1px solid #f9fafb">
            <td class="label">Thời gian ước tính</td>
            <?php foreach(['distance','time','cost'] as $m): ?>
              <td class="val <?= $cls($m,$best_t,$worst_t) ?>">
                <?= $metrics_by_mode[$m]['time_min'] ?> phút
                <?= $m===$best_t && $best_t!==$worst_t ? ' ✓' : '' ?>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr style="border-bottom:1px solid #f9fafb">
            <td class="label">Chi phí vận hành</td>
            <?php foreach(['distance','time','cost'] as $m): ?>
              <td class="val <?= $cls($m,$best_c,$worst_c) ?>">
                <?= number_format($metrics_by_mode[$m]['cost_vnd']) ?>đ
                <?= $m===$best_c && $best_c!==$worst_c ? ' ✓' : '' ?>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr style="border-bottom:1px solid #f9fafb">
            <td class="label">Doanh thu (phí khách)</td>
            <?php foreach(['distance','time','cost'] as $m): ?>
              <td class="val" style="color:#D97706"><?= number_format($metrics_by_mode[$m]['revenue_vnd']) ?>đ</td>
            <?php endforeach; ?>
          </tr>
          <tr style="background:#f9fafb">
            <td class="label" style="font-weight:700;color:#15803d">Lợi nhuận ròng</td>
            <?php foreach(['distance','time','cost'] as $m):
              $p = $metrics_by_mode[$m]['profit_vnd'];
            ?>
              <td class="val <?= $cls($m,$best_pf,$worst_pf) ?>" style="<?= $p<0?'color:#DC2626':'' ?>">
                <?= number_format($p) ?>đ
                <?= $m===$best_pf && $best_pf!==$worst_pf ? ' 🏆' : '' ?>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="label">Số điểm giao</td>
            <?php foreach(['distance','time','cost'] as $m): ?>
              <td class="val" style="color:#6b7280;font-weight:500"><?= $metrics_by_mode[$m]['stops'] ?> đơn</td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
      <?php if(!empty($route_settings)): ?>
      <div class="mt-2" style="font-size:.7rem;color:#9ca3af">
        <i class="bi bi-info-circle me-1"></i>
        Giả định: <?= (int)$route_settings['avg_speed_kmh'] ?> km/h ·
        <?= number_format($route_settings['cost_per_km']) ?>đ/km ·
        dừng <?= (int)$route_settings['handle_min_per_stop'] ?>'/điểm
      </div>
      <?php endif; ?>
    </div>

    <?php
      $plan_meta = [
        'distance' => ['🅐 Khoảng cách',  '#1A3C5E', '#EFF6FF'],
        'time'     => ['🅑 Thời gian',    '#D97706', '#FEF3C7'],
        'cost'     => ['🅒 Chi phí',      '#16A34A', '#DCFCE7'],
      ];
    ?>
    <?php foreach($plan_meta as $mode => [$label, $color, $bg]): ?>
    <div class="card-custom mb-3" style="border-left:3px solid <?= $color ?>">
      <div class="section-title" style="color:<?= $color ?>">
        <?= $label ?>
        <?php if($recommendation===$mode): ?>
          <span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-size:.7rem;margin-left:6px">🏆 Khuyến nghị</span>
        <?php endif; ?>
        <span style="float:right;font-size:.72rem;color:#6b7280;font-weight:500">
          <?= number_format($metrics_by_mode[$mode]['distance_km'],1) ?>km ·
          <?= $metrics_by_mode[$mode]['time_min'] ?>'·
          LN <?= number_format($metrics_by_mode[$mode]['profit_vnd']) ?>đ
        </span>
      </div>
      <?php foreach($route_by_mode[$mode] as $idx=>$r): ?>
      <div class="route-ab-card">
        <div class="route-ab-badge" style="background:<?= $bg ?>;color:<?= $color ?>"><?= $idx+1 ?></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.85rem">#<?= $r['id'] ?> — <?= htmlspecialchars($r['cargo_name']) ?></div>
          <div style="font-size:.73rem;color:#9ca3af;margin-top:2px"><?= htmlspecialchars(mb_substr($r['delivery_address'],0,55)) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="col-md-7">
    <div class="card-custom" style="position:sticky;top:20px">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="section-title mb-0">Bản đồ so sánh lộ trình</div>
        <div class="d-flex gap-2 flex-wrap">
          <button id="btn-show-distance" onclick="showRoute('distance')" style="padding:4px 12px;font-size:.75rem;background:#1A3C5E;color:#fff;border:none;border-radius:8px;cursor:pointer">🅐 Khoảng cách</button>
          <button id="btn-show-time" onclick="showRoute('time')" style="padding:4px 12px;font-size:.75rem;background:#fff;color:#D97706;border:1.5px solid #D97706;border-radius:8px;cursor:pointer">🅑 Thời gian</button>
          <button id="btn-show-cost" onclick="showRoute('cost')" style="padding:4px 12px;font-size:.75rem;background:#fff;color:#16A34A;border:1.5px solid #16A34A;border-radius:8px;cursor:pointer">🅒 Chi phí</button>
        </div>
      </div>
      <div id="route-map"></div>
    </div>
  </div>
</div>
<?php else: ?>
  <div class="card-custom text-center py-5">
    <i class="bi bi-bar-chart-steps" style="font-size:2.5rem;color:#d1d5db"></i>
    <p class="mt-3 text-muted">Chọn tài xế và nhấn <strong>So sánh</strong> để xem kết quả.</p>
  </div>
<?php endif; ?>

<?php if(!empty($route_a) && isset($_GET['driver_id']) && $_GET['driver_id']): ?>
<!-- Nút áp dụng phương án -->
<div class="card-custom mt-3" style="border:2px solid #86efac;background:#f0fdf4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <div style="font-weight:700;color:#15803d;font-size:.95rem">
        <i class="bi bi-send-check me-2"></i>Gửi lộ trình cho tài xế
      </div>
      <div style="font-size:.82rem;color:#166534;margin-top:2px">
        Coordinator chọn phương án → lưu vào hệ thống → tài xế nhận thông báo ngay
      </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <!-- Gửi phương án Khoảng cách (lưu plan_type='A') -->
      <form method="POST" action="index.php?page=coordinator_dashboard">
        <input type="hidden" name="act" value="save_route_plan">
        <input type="hidden" name="driver_id" value="<?= $_GET['driver_id'] ?>">
        <input type="hidden" name="plan_type" value="A">
        <?php foreach($route_a as $r): ?>
          <input type="hidden" name="order_ids[]" value="<?= $r['id'] ?>">
        <?php endforeach; ?>
        <button type="submit" style="padding:9px 18px;background:#1A3C5E;color:#fff;border:none;border-radius:10px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <i class="bi bi-send me-1"></i> Gửi: Khoảng cách
          <?php if($recommendation==='distance'): ?><span style="background:#dcfce7;color:#15803d;padding:1px 6px;border-radius:10px;font-size:.7rem;margin-left:4px">🏆 Khuyến nghị</span><?php endif; ?>
        </button>
      </form>
      <!-- Gửi phương án Thời gian (lưu plan_type='C') -->
      <form method="POST" action="index.php?page=coordinator_dashboard">
        <input type="hidden" name="act" value="save_route_plan">
        <input type="hidden" name="driver_id" value="<?= $_GET['driver_id'] ?>">
        <input type="hidden" name="plan_type" value="C">
        <?php foreach($route_by_mode['time'] as $r): ?>
          <input type="hidden" name="order_ids[]" value="<?= $r['id'] ?>">
        <?php endforeach; ?>
        <button type="submit" style="padding:9px 18px;background:#D97706;color:#fff;border:none;border-radius:10px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <i class="bi bi-send me-1"></i> Gửi: Thời gian
          <?php if($recommendation==='time'): ?><span style="background:#dcfce7;color:#15803d;padding:1px 6px;border-radius:10px;font-size:.7rem;margin-left:4px">🏆 Khuyến nghị</span><?php endif; ?>
        </button>
      </form>
      <!-- Gửi phương án Chi phí (lưu plan_type='B') -->
      <form method="POST" action="index.php?page=coordinator_dashboard">
        <input type="hidden" name="act" value="save_route_plan">
        <input type="hidden" name="driver_id" value="<?= $_GET['driver_id'] ?>">
        <input type="hidden" name="plan_type" value="B">
        <?php foreach($route_b as $r): ?>
          <input type="hidden" name="order_ids[]" value="<?= $r['id'] ?>">
        <?php endforeach; ?>
        <button type="submit" style="padding:9px 18px;background:#16A34A;color:#fff;border:none;border-radius:10px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <i class="bi bi-send me-1"></i> Gửi: Chi phí
          <?php if($recommendation==='cost'): ?><span style="background:#dcfce7;color:#15803d;padding:1px 6px;border-radius:10px;font-size:.7rem;margin-left:4px">🏆 Khuyến nghị</span><?php endif; ?>
        </button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php endif; ?>

<?php elseif($action==='map'): ?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div><h4>Bản đồ tổng quan</h4><p>Vị trí tài xế và đơn hàng đang vận chuyển</p></div>
</div>
<div class="card-custom">
  <!-- Legend -->
  <div class="d-flex gap-3 mb-3 flex-wrap" style="font-size:.78rem">
    <span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:14px;height:14px;background:#2563EB;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.3);display:inline-block"></span>
      Tài xế (GPS thực tế)
    </span>
    <span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:14px;height:14px;background:#9ca3af;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.3);display:inline-block"></span>
      Tài xế (GPS cũ/chưa có)
    </span>
    <span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:10px;height:10px;background:#16A34A;border-radius:50%;display:inline-block"></span>
      Điểm nhận hàng
    </span>
    <span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:10px;height:10px;background:#DC2626;border-radius:50%;display:inline-block"></span>
      Điểm giao hàng
    </span>
    <span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:30px;height:3px;background:#F97316;display:inline-block;border-radius:2px"></span>
      Tuyến đường
    </span>
  </div>
  <div id="map"></div>
</div>
<?php endif; ?>

<div class="modal-custom" id="reject-modal">
  <div class="modal-box">
    <h5><i class="bi bi-x-circle text-danger me-2"></i>Từ chối đơn hàng</h5>
    <form method="POST" action="index.php?page=coordinator_dashboard">
      <input type="hidden" name="act" value="reject">
      <input type="hidden" name="order_id" value="<?= $order_detail['id'] ?? 0 ?>">
      <div class="mb-3">
        <label class="form-label">Lý do từ chối <span class="text-danger">*</span></label>
        <textarea name="reject_reason" class="form-control" rows="3" required placeholder="Nhập lý do từ chối..."></textarea>
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn-red"><i class="bi bi-x-lg"></i> Xác nhận từ chối</button>
        <button type="button" class="btn-navy" onclick="document.getElementById('reject-modal').classList.remove('show')">Hủy</button>
      </div>
    </form>
  </div>
</div>

<?php
$content  = ob_get_clean();
$extra_js = '';

$extra_js .= '<script>
function selectMode(mode){
  var cards = document.querySelectorAll(".optimize-mode-card");
  cards.forEach(function(card){
    var input = card.querySelector("input[type=radio]");
    var color = card.getAttribute("data-color");
    var bg    = card.getAttribute("data-bg");
    if(!input) return;

    if(input.value === mode){
      input.checked = true;
      card.classList.add("active");
      card.style.border = "2px solid " + color;
      card.style.background = bg;
    } else {
      input.checked = false;
      card.classList.remove("active");
      card.style.border = "1.5px solid #e5e7eb";
      card.style.background = "#fff";
    }
  });
}

document.addEventListener("DOMContentLoaded", function(){
  document.querySelectorAll(".optimize-mode-card").forEach(function(card){
    card.addEventListener("click", function(){
      var mode = this.getAttribute("data-mode");
      selectMode(mode);
    });
  });

  var rejectModal = document.getElementById("reject-modal");
  if(rejectModal){
    rejectModal.addEventListener("click", function(e){
      if(e.target === this) this.classList.remove("show");
    });
  }
});

async function getOsrmRoute(coords){
  if(!coords || coords.length < 2) return null;

  var coordStr = coords.map(function(c){
    return c[1] + "," + c[0];
  }).join(";");

  var url = "https://router.project-osrm.org/route/v1/driving/" + coordStr + "?overview=full&geometries=geojson";

  try{
    var res = await fetch(url);
    if(!res.ok) throw new Error("OSRM failed");
    var data = await res.json();
    if(!data.routes || !data.routes.length) throw new Error("No route");
    return data.routes[0];
  }catch(e){
    return null;
  }
}

function drawGeoJsonRoute(map, route, color){
  if(!route || !route.geometry || !route.geometry.coordinates) return null;

  var latlngs = route.geometry.coordinates.map(function(c){
    return [c[1], c[0]];
  });

  return L.polyline(latlngs, {
    color: color,
    weight: 4,
    opacity: 0.9
  }).addTo(map);
}

function drawStraightFallback(map, coords, color){
  if(!coords || coords.length < 2) return null;

  return L.polyline(coords, {
    color: color,
    weight: 3,
    dashArray: "8 6",
    opacity: 0.8
  }).addTo(map);
}
</script>';

if($action==='order_detail' && $order_detail):
$extra_js .= '<script>
window.addEventListener("load", async function(){
  var map=L.map("detail-map").setView(['.$order_detail['pickup_lat'].','.$order_detail['pickup_lng'].'],12);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(map);

  var pI=L.divIcon({html:\'<div style="background:#16A34A;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>\',iconSize:[14,14],iconAnchor:[7,7]});
  var dI=L.divIcon({html:\'<div style="background:#DC2626;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>\',iconSize:[14,14],iconAnchor:[7,7]});

  L.marker(['.$order_detail['pickup_lat'].','.$order_detail['pickup_lng'].'],{icon:pI}).addTo(map).bindPopup("Điểm nhận").openPopup();
  L.marker(['.$order_detail['delivery_lat'].','.$order_detail['delivery_lng'].'],{icon:dI}).addTo(map).bindPopup("Điểm giao");

  var coords = [
    ['.$order_detail['pickup_lat'].','.$order_detail['pickup_lng'].'],
    ['.$order_detail['delivery_lat'].','.$order_detail['delivery_lng'].']
  ];

  var route = await getOsrmRoute(coords);
  var line = route ? drawGeoJsonRoute(map, route, "#F97316") : drawStraightFallback(map, coords, "#F97316");
  if(line){ map.fitBounds(line.getBounds(), {padding:[30,30]}); }

  map.invalidateSize();
});
</script>';
endif;

if($action==='suggest_route' && !empty($route_suggestion) && ($active_tab??'suggest') === 'suggest'):
$pts_suggest = json_encode(array_map(fn($r)=>[
  'lat'=>$r['delivery_lat'],
  'lng'=>$r['delivery_lng'],
  'label'=>'#'.$r['id'].' '.$r['cargo_name'],
  'fee'=>$r['estimated_fee']
], $route_suggestion));
$start_suggest = json_encode($route_start);
$extra_js .= '<script>
window.addEventListener("load", async function(){
  var rmap = L.map("route-map").setView([21.028,105.834],11);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(rmap);

  var pts = '.$pts_suggest.';
  var start = '.$start_suggest.';
  var coords = [];

  if(start && start.lat && start.lng){
    var startLatLng = [start.lat, start.lng];
    coords.push(startLatLng);

    var sIcon = L.divIcon({
      html: "<div style=\'background:#1A3C5E;color:#fff;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)\'>S</div>",
      iconSize:[26,26],
      iconAnchor:[13,13]
    });

    L.marker(startLatLng,{icon:sIcon}).addTo(rmap).bindPopup(start.label || "Điểm bắt đầu");
  }

  pts.forEach(function(p, i){
    var latlng = [p.lat, p.lng];
    coords.push(latlng);

    var ic = L.divIcon({
      html: "<div style=\'background:#F97316;color:#fff;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)\'>"+(i+1)+"</div>",
      iconSize:[26,26],
      iconAnchor:[13,13]
    });

    L.marker(latlng,{icon:ic}).addTo(rmap).bindPopup("<strong>"+p.label+"</strong><br>Phí: "+Number(p.fee).toLocaleString("vi-VN")+"đ");
  });

  if(coords.length > 1){
    var route = await getOsrmRoute(coords);
    var line = route ? drawGeoJsonRoute(rmap, route, "#F97316") : drawStraightFallback(rmap, coords, "#F97316");
    if(line){ rmap.fitBounds(line.getBounds(), {padding:[30,30]}); }
  } else if(coords.length === 1){
    rmap.setView(coords[0], 13);
  }

  rmap.invalidateSize();
});
</script>';
endif;

if($action==='suggest_route' && !empty($route_by_mode) && ($active_tab??'suggest') === 'compare'):
$pts_payload = [];
foreach (['distance','time','cost'] as $m) {
  $pts_payload[$m] = array_map(fn($r)=>[
    'lat'=>$r['delivery_lat'],
    'lng'=>$r['delivery_lng'],
    'label'=>'#'.$r['id'].' '.$r['cargo_name'],
    'fee'=>$r['estimated_fee']
  ], $route_by_mode[$m]);
}
$pts_json      = json_encode($pts_payload);
$start_compare = json_encode($route_start);
$extra_js .= '<script>
var routePts = '.$pts_json.';
var routeStart = '.$start_compare.';
var modeColors = {distance:"#1A3C5E", time:"#D97706", cost:"#16A34A"};
var rmap, layers = {distance:{markers:[],poly:null}, time:{markers:[],poly:null}, cost:{markers:[],poly:null}};
var startMarker = null;

window.addEventListener("load", async function(){
  rmap = L.map("route-map").setView([21.028,105.834],11);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(rmap);

  if(routeStart && routeStart.lat && routeStart.lng){
    var sIcon = L.divIcon({
      html: "<div style=\'background:#1A3C5E;color:#fff;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)\'>S</div>",
      iconSize:[26,26],
      iconAnchor:[13,13]
    });
    startMarker = L.marker([routeStart.lat, routeStart.lng], {icon:sIcon}).bindPopup(routeStart.label || "Điểm bắt đầu");
  }

  for (var mode of ["distance","time","cost"]){
    layers[mode].poly = await buildRouteLayer(routePts[mode], modeColors[mode], layers[mode].markers);
  }

  showRoute("distance");
  rmap.invalidateSize();
});

async function buildRouteLayer(pts, color, markerLayer){
  var coords = [];

  if(routeStart && routeStart.lat && routeStart.lng){
    coords.push([routeStart.lat, routeStart.lng]);
  }

  pts.forEach(function(p, i){
    var latlng = [p.lat, p.lng];
    coords.push(latlng);

    var ic = L.divIcon({
      html:"<div style=\'background:"+color+";color:#fff;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)\'>"+(i+1)+"</div>",
      iconSize:[26,26],
      iconAnchor:[13,13]
    });

    var m = L.marker(latlng,{icon:ic}).bindPopup("<strong>"+p.label+"</strong><br>Phí: "+Number(p.fee).toLocaleString("vi-VN")+"đ");
    markerLayer.push(m);
  });

  if(coords.length <= 1) return null;

  var route = await getOsrmRoute(coords);
  if(route){
    var latlngs = route.geometry.coordinates.map(function(c){ return [c[1], c[0]]; });
    return L.polyline(latlngs, {color:color, weight:4, opacity:0.9});
  }

  return L.polyline(coords, {color:color, weight:3, dashArray:"8 6", opacity:0.8});
}

function showRoute(mode){
  ["distance","time","cost"].forEach(function(k){
    layers[k].markers.forEach(function(m){ if(rmap.hasLayer(m)) rmap.removeLayer(m); });
    if(layers[k].poly && rmap.hasLayer(layers[k].poly)) rmap.removeLayer(layers[k].poly);
  });
  if(startMarker && rmap.hasLayer(startMarker)) rmap.removeLayer(startMarker);

  var lyr   = layers[mode] || layers["distance"];
  var color = modeColors[mode] || "#1A3C5E";

  if(startMarker) startMarker.addTo(rmap);
  lyr.markers.forEach(function(m){ m.addTo(rmap); });

  if(lyr.poly){
    lyr.poly.addTo(rmap);
    rmap.fitBounds(lyr.poly.getBounds(), {padding:[30,30]});
  } else if(lyr.markers.length === 1){
    rmap.setView(lyr.markers[0].getLatLng(), 13);
  }

  ["distance","time","cost"].forEach(function(k){
    var btn = document.getElementById("btn-show-"+k);
    if(!btn) return;
    var c = modeColors[k];
    if(k === mode){
      btn.setAttribute("style","padding:4px 12px;font-size:.75rem;background:"+c+";color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:600");
    } else {
      btn.setAttribute("style","padding:4px 12px;font-size:.75rem;background:#fff;color:"+c+";border:1.5px solid "+c+";border-radius:8px;cursor:pointer");
    }
  });
}
</script>';
elseif($action==='suggest_route'):
$extra_js .= '<script>
window.addEventListener("load",function(){
  var el = document.getElementById("route-map");
  if(!el) return;
  var m=L.map("route-map").setView([21.028,105.834],11);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(m);
});
</script>';
endif;

if($action==='map'):
$map_orders = array_values(array_filter($orders, fn($o)=>in_array($o['status'],['assigned','picked_up','in_transit'])));
$map_points = json_encode(array_map(fn($o)=>[
    'id'           => $o['id'],
    'pickup_lat'   => $o['pickup_lat'],
    'pickup_lng'   => $o['pickup_lng'],
    'delivery_lat' => $o['delivery_lat'],
    'delivery_lng' => $o['delivery_lng'],
    'cargo_name'   => $o['cargo_name'],
    'driver_name'  => $o['driver_name'] ?? '',
], $map_orders));

// Dữ liệu tài xế kèm GPS
$map_drivers = json_encode(array_map(fn($d)=>[
    'id'         => $d['id'],
    'name'       => $d['full_name'],
    'orders'     => $d['active_orders'],
    'lat'        => $d['lat'] ? (float)$d['lat'] : null,
    'lng'        => $d['lng'] ? (float)$d['lng'] : null,
    'has_gps'    => (bool)$d['has_gps'],
    'gps_time'   => $d['gps_updated_at'] ?? null,
], $drivers_with_location));

ob_start(); ?>
<script>
window.addEventListener("load", async function(){
  var omap = L.map("map").setView([21.028,105.834],11);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(omap);

  var items   = <?= $map_points ?>;
  var drivers = <?= $map_drivers ?>;
  var allBounds = [];

  // ── Vẽ icon tài xế ───────────────────────────────────────
  drivers.forEach(function(d) {
    if (!d.lat || !d.lng) return;

    var color  = d.has_gps ? "#2563EB" : "#9ca3af";
    var gpsInfo = d.has_gps
      ? "GPS cập nhật: " + d.gps_time
      : "GPS chưa cập nhật hoặc quá cũ";

    var driverIcon = L.divIcon({
      html: "<div style='background:" + color + ";color:#fff;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.35)'>🚗</div>",
      iconSize: [32,32],
      iconAnchor: [16,16]
    });

    var marker = L.marker([d.lat, d.lng], {icon: driverIcon, zIndexOffset: 1000})
      .addTo(omap)
      .bindPopup(
        "<strong>" + d.name + "</strong><br>" +
        "Đơn đang chạy: " + d.orders + "<br>" +
        "<span style='font-size:.78rem;color:#6b7280'>" + gpsInfo + "</span>"
      );

    allBounds.push(L.latLng(d.lat, d.lng));
  });

  // ── Vẽ đơn hàng + tuyến đường ───────────────────────────
  for (const o of items) {
    var pI = L.divIcon({html:"<div style='background:#16A34A;width:10px;height:10px;border-radius:50%;border:2px solid #fff'></div>",iconSize:[10,10],iconAnchor:[5,5]});
    var dI = L.divIcon({html:"<div style='background:#DC2626;width:10px;height:10px;border-radius:50%;border:2px solid #fff'></div>",iconSize:[10,10],iconAnchor:[5,5]});

    var p = [o.pickup_lat,  o.pickup_lng];
    var d = [o.delivery_lat, o.delivery_lng];

    L.marker(p,{icon:pI}).addTo(omap).bindPopup("#"+o.id+" — Điểm nhận" + (o.driver_name ? "<br>Tài xế: "+o.driver_name : ""));
    L.marker(d,{icon:dI}).addTo(omap).bindPopup("#"+o.id+" — "+o.cargo_name + (o.driver_name ? "<br>Tài xế: "+o.driver_name : ""));

    var route = await getOsrmRoute([p, d]);
    var line  = route ? drawGeoJsonRoute(omap, route, "#F97316") : drawStraightFallback(omap, [p, d], "#F97316");
    if (line) allBounds.push(line.getBounds());
  }

  if (allBounds.length) {
    var merged = L.latLngBounds(allBounds);
    omap.fitBounds(merged, {padding:[40,40]});
  }
});
</script>
<?php $extra_js .= ob_get_clean();
endif;

include 'app/views/layouts/coordinator.php';