<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kế toán – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--navy:#1A3C5E;--navy-dark:#0F2942;--orange:#F97316;--bg:#F1F5F9;}
    body{background:var(--bg);font-family:'Segoe UI',sans-serif;}
    .sidebar{width:240px;min-height:100vh;position:fixed;top:0;left:0;background:linear-gradient(180deg,var(--navy-dark),var(--navy));display:flex;flex-direction:column;z-index:100;}
    .sidebar-brand{padding:20px 18px;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,.08);}
    .sidebar-brand .icon{width:38px;height:38px;background:var(--orange);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;flex-shrink:0;}
    .sidebar-brand span{color:#fff;font-weight:700;font-size:.95rem;}
    .sidebar-brand small{color:rgba(255,255,255,.5);font-size:.72rem;display:block;}
    .sidebar-menu{padding:14px 0;flex:1;}
    .menu-label{color:rgba(255,255,255,.35);font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:10px 18px 5px;}
    .sidebar-menu a{display:flex;align-items:center;gap:10px;padding:10px 18px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.88rem;border-left:3px solid transparent;transition:all .2s;}
    .sidebar-menu a:hover,.sidebar-menu a.active{background:rgba(255,255,255,.08);color:#fff;border-left-color:var(--orange);}
    .sidebar-menu a i{font-size:1rem;width:18px;text-align:center;}
    .sidebar-footer{padding:14px 18px;border-top:1px solid rgba(255,255,255,.08);}
    .sidebar-footer a{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.6);text-decoration:none;font-size:.85rem;}
    .sidebar-footer a:hover{color:#fff;}
    .main{margin-left:240px;padding:28px;}
    .page-header{margin-bottom:22px;}
    .page-header h4{font-size:1.25rem;font-weight:700;color:var(--navy);margin:0;}
    .page-header p{font-size:.83rem;color:#6b7280;margin:3px 0 0;}
    .stat-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;align-items:center;gap:14px;}
    .stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
    .stat-card h3{font-size:1.5rem;font-weight:700;margin:0;color:var(--navy);}
    .stat-card p{margin:0;font-size:.82rem;color:#6b7280;}
    .card-custom{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:22px;}
    .btn-orange{background:var(--orange);border:none;color:#fff;border-radius:10px;padding:8px 18px;font-size:.88rem;font-weight:600;display:inline-flex;align-items:center;gap:7px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-orange:hover{background:#EA6A0A;color:#fff;}
    .btn-navy{background:var(--navy);border:none;color:#fff;border-radius:10px;padding:8px 18px;font-size:.88rem;font-weight:600;display:inline-flex;align-items:center;gap:7px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-navy:hover{background:var(--navy-dark);color:#fff;}
    .btn-green{background:#16A34A;border:none;color:#fff;border-radius:10px;padding:7px 16px;font-size:.85rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:background .2s;}
    .btn-green:hover{background:#15803D;}
    .btn-gray{background:#6b7280;border:none;color:#fff;border-radius:10px;padding:7px 16px;font-size:.85rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:background .2s;}
    .btn-gray:hover{background:#4b5563;}
    .form-control,.form-select{border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 13px;font-size:.88rem;transition:border-color .2s;}
    .form-control:focus,.form-select:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,.1);}
    .section-title{font-size:.75rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.07em;margin:16px 0 12px;display:flex;align-items:center;gap:8px;}
    .section-title::after{content:'';flex:1;height:1px;background:#f0f0f0;}
    .table thead th{font-size:.73rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;border-bottom:2px solid #f0f0f0;padding:9px 12px;}
    .table tbody td{padding:11px 12px;font-size:.87rem;vertical-align:middle;border-bottom:1px solid #f9f9f9;}
    .table tbody tr:hover{background:#fafafa;}
    .pay-paid{background:#DCFCE7;color:#15803D;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .pay-unpaid{background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .method-badge{padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .method-cash{background:#F0FDF4;color:#15803D;}
    .method-transfer{background:#EFF6FF;color:#1D4ED8;}
    .method-none{background:#F1F5F9;color:#9ca3af;}
    .alert{border-radius:10px;font-size:.87rem;padding:10px 14px;}
    .revenue-big{font-size:2rem;font-weight:700;color:var(--orange);}
    .chart-wrap{height:200px;position:relative;}
  </style>
  <style>
    .confirm-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center;}
    .confirm-overlay.show{display:flex;}
    .confirm-box{background:#fff;border-radius:20px;padding:32px 28px;width:100%;max-width:400px;box-shadow:0 24px 64px rgba(0,0,0,.2);text-align:center;animation:popIn .2s ease;}
    @keyframes popIn{from{transform:scale(.9);opacity:0}to{transform:scale(1);opacity:1}}
    .confirm-icon{width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 16px;}
    .confirm-box h5{font-size:1.1rem;font-weight:700;color:var(--navy);margin-bottom:8px;}
    .confirm-box p{font-size:.9rem;color:#6b7280;margin-bottom:24px;}
    .confirm-btns{display:flex;gap:10px;justify-content:center;}
    .confirm-btns button{border:none;border-radius:10px;padding:10px 28px;font-size:.92rem;font-weight:600;cursor:pointer;transition:all .2s;}
    .btn-cancel-modal{background:#F1F5F9;color:#374151;}
    .btn-cancel-modal:hover{background:#e2e8f0;}
  </style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Kế toán</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=accountant_dashboard" class="<?= $action==='dashboard'?'active':'' ?>">
      <i class="bi bi-grid-1x2"></i> Tổng quan
    </a>
    <a href="index.php?page=accountant_dashboard&action=invoices" class="<?= $action==='invoices'?'active':'' ?>">
      <i class="bi bi-receipt"></i> Danh sách hóa đơn
    </a>
    <a href="index.php?page=accountant_dashboard&action=invoices&status=unpaid" class="<?= ($action==='invoices'&&($filter_status??'')==='unpaid')?'active':'' ?>">
      <i class="bi bi-hourglass-split"></i> Chờ đối chiếu
      <?php if(($stats['awaiting']??0)>0): ?>
        <span style="background:var(--orange);color:#fff;border-radius:10px;padding:1px 7px;font-size:.7rem;margin-left:auto"><?= $stats['awaiting'] ?></span>
      <?php endif; ?>
    </a>
    <a href="index.php?page=accountant_dashboard&action=report" class="<?= $action==='report'?'active':'' ?>">
      <i class="bi bi-bar-chart"></i> Báo cáo doanh thu
    </a>
  </div>
  <div class="sidebar-footer">
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>

<div class="main">
<?php if($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if($action==='dashboard'): ?>
<!-- ══ DASHBOARD ══════════════════════════════════════════ -->
<div class="page-header">
  <h4>Tổng quan tài chính</h4>
  <p>Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?>!</p>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-receipt" style="color:var(--orange)"></i></div>
      <div><h3><?= $stats['total'] ?></h3><p>Tổng hóa đơn</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-hourglass-split" style="color:#D97706"></i></div>
      <div>
        <h3><?= $stats['awaiting'] ?></h3>
        <p>Chờ kế toán đối chiếu</p>
        <?php if(($stats['unpaid'] ?? 0) > 0): ?>
        <div style="font-size:.7rem;color:#9ca3af;margin-top:2px"><?= $stats['unpaid'] ?> chưa có báo cáo</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $stats['paid'] ?></h3><p>Đã thanh toán</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EFF6FF"><i class="bi bi-cash-stack" style="color:#2563EB"></i></div>
      <div>
        <h3 style="font-size:1.1rem"><?= number_format($stats['revenue']) ?>đ</h3>
        <p>Doanh thu đã thu</p>
      </div>
    </div>
  </div>
</div>

<!-- Hóa đơn chờ kế toán đối chiếu -->
<?php
// "Chờ xác nhận" = tài xế đã báo cáo, kế toán cần đối chiếu
$awaiting_list = array_filter($invoices, fn($i) =>
    in_array($i['payment_status'], ['cash_collected','transfer_pending'], true)
    && $i['order_status']==='delivered'
);
if(!empty($awaiting_list)):
?>
<div class="card-custom mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)"><i class="bi bi-hourglass-split text-warning me-2"></i>Hóa đơn chờ kế toán đối chiếu</strong>
    <a href="index.php?page=accountant_dashboard&action=invoices&status=unpaid" style="font-size:.83rem;color:var(--orange);text-decoration:none">Xem tất cả →</a>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã HĐ</th><th>Khách hàng</th><th>Hình thức / Mã GD</th><th>Tài xế báo</th><th>Số tiền</th><th>Thao tác</th></tr></thead>
      <tbody>
      <?php foreach(array_slice($awaiting_list,0,5) as $inv): ?>
      <tr>
        <td>
          <strong style="color:var(--navy)">#<?= $inv['id'] ?></strong>
          <div style="font-size:.72rem;color:#9ca3af">Đơn #<?= $inv['order_id'] ?></div>
        </td>
        <td>
          <?= htmlspecialchars($inv['customer_name']) ?>
          <div style="font-size:.72rem;color:#9ca3af"><?= htmlspecialchars($inv['cargo_name']) ?></div>
        </td>
        <td>
          <?php if($inv['payment_method']==='transfer'): ?>
            <span class="method-badge method-transfer"><i class="bi bi-credit-card me-1"></i>Chuyển khoản</span>
            <?php if(!empty($inv['transfer_reference'])): ?>
              <div style="margin-top:4px">
                <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;font-size:.75rem;color:#92400E">
                  <?= htmlspecialchars($inv['transfer_reference']) ?>
                </code>
              </div>
            <?php endif; ?>
          <?php else: ?>
            <span class="method-badge method-cash"><i class="bi bi-cash me-1"></i>Tiền mặt</span>
            <div style="font-size:.7rem;color:#92400E;margin-top:2px">Chờ tài xế nộp két</div>
          <?php endif; ?>
        </td>
        <td style="font-size:.78rem">
          <?php if(!empty($inv['reported_by_name'])): ?>
            <div><?= htmlspecialchars($inv['reported_by_name']) ?></div>
          <?php endif; ?>
          <?php if(!empty($inv['reported_at'])): ?>
            <div style="color:#9ca3af"><?= date('d/m H:i', strtotime($inv['reported_at'])) ?></div>
          <?php endif; ?>
        </td>
        <td style="color:var(--orange);font-weight:700;white-space:nowrap"><?= number_format($inv['total_amount']) ?>đ</td>
        <td style="white-space:nowrap">
          <a href="index.php?page=accountant_dashboard&action=invoices&status=unpaid" class="btn-navy" style="padding:5px 12px;font-size:.78rem">
            <i class="bi bi-eye"></i> Xử lý
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- Tóm tắt doanh thu -->
<div class="row g-3">
  <div class="col-md-6">
    <div class="card-custom">
      <div class="section-title">Doanh thu đã thu</div>
      <div class="revenue-big"><?= number_format($stats['revenue']) ?>đ</div>
      <div style="font-size:.82rem;color:#6b7280;margin-top:6px">Từ <?= $stats['paid'] ?> hóa đơn đã xác nhận</div>
      <hr style="border-color:#f0f0f0;margin:14px 0">
      <div class="d-flex justify-content-between" style="font-size:.85rem">
        <span class="text-muted">Doanh thu chờ thu</span>
        <strong style="color:#D97706"><?= number_format($stats['pending_revenue']) ?>đ</strong>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card-custom">
      <div class="section-title">Tỷ lệ thanh toán</div>
      <?php
      $total = $stats['total'] ?: 1;
      $pct   = round($stats['paid'] / $total * 100);
      ?>
      <div style="font-size:2rem;font-weight:700;color:var(--navy)"><?= $pct ?>%</div>
      <div style="font-size:.82rem;color:#6b7280;margin-bottom:12px">Hóa đơn đã được xác nhận</div>
      <div style="background:#f0f0f0;border-radius:20px;height:10px;overflow:hidden">
        <div style="background:var(--orange);height:100%;width:<?= $pct ?>%;border-radius:20px;transition:width .5s"></div>
      </div>
      <div class="d-flex justify-content-between mt-2" style="font-size:.78rem;color:#9ca3af">
        <span><?= $stats['paid'] ?> đã TT</span>
        <span><?= $stats['unpaid'] ?> chưa TT</span>
      </div>
    </div>
  </div>
</div>

<?php elseif($action==='invoices'): ?>
<!-- ══ DANH SÁCH HÓA ĐƠN ══════════════════════════════════ -->
<div class="page-header">
  <h4>Danh sách hóa đơn</h4>
  <p><?= count($invoices) ?> hóa đơn</p>
</div>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-2 align-items-end">
    <input type="hidden" name="page" value="accountant_dashboard">
    <input type="hidden" name="action" value="invoices">
    <div class="col-md-4">
      <input type="text" name="search" class="form-control" placeholder="Tìm khách hàng, hàng hóa..."
             value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">Tất cả trạng thái</option>
        <option value="unpaid"   <?= $filter_status==='unpaid'  ?'selected':'' ?>>Chưa thanh toán (mọi loại)</option>
        <option value="awaiting" <?= $filter_status==='awaiting'?'selected':'' ?>>Chờ kế toán đối chiếu</option>
        <option value="rejected" <?= $filter_status==='rejected'?'selected':'' ?>>Bị từ chối</option>
        <option value="paid"     <?= $filter_status==='paid'    ?'selected':'' ?>>Đã thanh toán</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="method" class="form-select">
        <option value="">Tất cả hình thức</option>
        <option value="cash"     <?= $filter_method==='cash'    ?'selected':'' ?>>Tiền mặt</option>
        <option value="transfer" <?= $filter_method==='transfer'?'selected':'' ?>>Chuyển khoản</option>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn-orange"><i class="bi bi-search"></i> Tìm</button>
      <a href="index.php?page=accountant_dashboard&action=invoices" class="btn-navy ms-1">Xóa lọc</a>
    </div>
  </form>
</div>
<div class="card-custom">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr><th>Mã HĐ</th><th>Đơn hàng</th><th>Khách hàng</th><th>Tài xế</th><th>Hình thức</th><th>Số tiền</th><th>Trạng thái</th><th>Xác nhận bởi</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
      <?php if(empty($invoices)): ?>
        <tr><td colspan="9" class="text-center text-muted py-4">Không có hóa đơn nào</td></tr>
      <?php else: ?>
      <?php foreach($invoices as $inv): ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $inv['id'] ?></strong><div style="font-size:.72rem;color:#9ca3af"><?= date('d/m/Y',strtotime($inv['created_at'])) ?></div></td>
        <td>
          <div style="font-size:.85rem">Đơn #<?= $inv['order_id'] ?></div>
          <div style="font-size:.75rem;color:#9ca3af"><?= htmlspecialchars($inv['cargo_name']) ?></div>
        </td>
        <td>
          <div><?= htmlspecialchars($inv['customer_name']) ?></div>
          <div style="font-size:.75rem;color:#9ca3af"><?= htmlspecialchars($inv['customer_phone']??'') ?></div>
        </td>
        <td style="font-size:.85rem"><?= $inv['driver_name'] ? htmlspecialchars($inv['driver_name']) : '<span class="text-muted">—</span>' ?></td>
        <td>
          <?php if($inv['payment_method']==='cash'): ?>
            <span class="method-badge method-cash"><i class="bi bi-cash me-1"></i>Tiền mặt</span>
          <?php elseif($inv['payment_method']==='transfer'): ?>
            <span class="method-badge method-transfer"><i class="bi bi-credit-card me-1"></i>Chuyển khoản</span>
            <?php if(!empty($inv['transfer_reference'])): ?>
            <div style="margin-top:3px">
              <code style="background:#fef3c7;padding:1px 5px;border-radius:3px;font-size:.7rem;color:#92400E">
                <?= htmlspecialchars($inv['transfer_reference']) ?>
              </code>
            </div>
            <?php endif; ?>
          <?php else: ?>
            <span class="method-badge method-none">Chưa ghi nhận</span>
          <?php endif; ?>
          <?php if(!empty($inv['driver_note'])): ?>
          <div style="font-size:.7rem;color:#6b7280;margin-top:3px;max-width:200px" title="<?= htmlspecialchars($inv['driver_note']) ?>">
            <i class="bi bi-chat-left-quote"></i> <?= htmlspecialchars(mb_substr($inv['driver_note'],0,40)) ?><?= mb_strlen($inv['driver_note'])>40?'…':'' ?>
          </div>
          <?php endif; ?>
        </td>
        <td style="color:var(--orange);font-weight:700;white-space:nowrap"><?= number_format($inv['total_amount']) ?>đ</td>
        <td>
          <?php
            $ps_meta = [
              'unpaid'           => ['#6b7280', '#F3F4F6', 'bi-circle',          'Chưa TT'],
              'cash_collected'   => ['#92400E', '#FEF3C7', 'bi-hourglass-split', 'TM chờ nộp két'],
              'transfer_pending' => ['#1E40AF', '#DBEAFE', 'bi-hourglass-split', 'CK chờ đối chiếu'],
              'paid'             => ['#15803D', '#DCFCE7', 'bi-check-circle',    'Đã TT'],
              'rejected'         => ['#991B1B', '#FEE2E2', 'bi-x-circle',        'Bị từ chối'],
            ];
            [$pc, $pb, $pi, $pl] = $ps_meta[$inv['payment_status']] ?? $ps_meta['unpaid'];
          ?>
          <span style="background:<?= $pb ?>;color:<?= $pc ?>;padding:3px 9px;border-radius:20px;font-size:.72rem;font-weight:600;white-space:nowrap">
            <i class="bi <?= $pi ?> me-1"></i><?= $pl ?>
          </span>
          <?php if(!empty($inv['reported_at']) && $inv['payment_status']!=='paid'): ?>
          <div style="font-size:.68rem;color:#9ca3af;margin-top:3px">
            TX báo: <?= date('d/m H:i', strtotime($inv['reported_at'])) ?>
          </div>
          <?php endif; ?>
        </td>
        <td style="font-size:.8rem">
          <?php if($inv['confirmed_by_name']): ?>
            <div><?= htmlspecialchars($inv['confirmed_by_name']) ?></div>
            <div style="color:#9ca3af"><?= date('d/m H:i',strtotime($inv['confirmed_at'])) ?></div>
            <?php if(!empty($inv['accountant_note'])): ?>
            <div style="font-size:.7rem;color:#6b7280;margin-top:3px;max-width:180px" title="<?= htmlspecialchars($inv['accountant_note']) ?>">
              <i class="bi bi-chat-left-quote"></i> <?= htmlspecialchars(mb_substr($inv['accountant_note'],0,30)) ?><?= mb_strlen($inv['accountant_note'])>30?'…':'' ?>
            </div>
            <?php endif; ?>
          <?php else: ?>
            <span class="text-muted">—</span>
          <?php endif; ?>
        </td>
        <td style="white-space:nowrap">
          <?php if(in_array($inv['payment_status'], ['cash_collected','transfer_pending'], true)): ?>
            <button type="button" class="btn-green" style="font-size:.78rem;padding:5px 10px" onclick="openConfirmInv(<?= $inv['id'] ?>, '<?= $inv['payment_method'] ?>')">
              <i class="bi bi-check-lg"></i> Xác nhận
            </button>
            <button type="button" class="btn-gray" style="font-size:.78rem;padding:5px 10px;background:#DC2626" onclick="openRejectInv(<?= $inv['id'] ?>)">
              <i class="bi bi-x-lg"></i> Từ chối
            </button>
          <?php elseif($inv['payment_status']==='paid'): ?>
            <form method="POST" action="index.php?page=accountant_dashboard&action=invoices" style="display:inline">
              <input type="hidden" name="act" value="cancel_payment">
              <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
              <button type="button" class="btn-gray" onclick="showConfirm(this.closest('form'),'cancel')" style="font-size:.78rem;padding:5px 10px">
                <i class="bi bi-arrow-counterclockwise"></i> Hủy
              </button>
            </form>
          <?php elseif($inv['order_status']!=='delivered'): ?>
            <span style="font-size:.78rem;color:#9ca3af">Chờ giao hàng</span>
          <?php else: ?>
            <span style="font-size:.78rem;color:#9ca3af">Chờ tài xế báo cáo</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif($action==='report'): ?>
<!-- ══ BÁO CÁO TÀI CHÍNH ══════════════════════════════════ -->
<div class="page-header d-flex justify-content-between align-items-start">
  <div><h4>Báo cáo tài chính</h4><p>Thống kê doanh thu & hóa đơn</p></div>
  <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
    <input type="hidden" name="page" value="accountant_dashboard">
    <input type="hidden" name="action" value="report">
    <select name="period" class="form-select" style="width:160px;font-size:.85rem" onchange="this.form.submit()">
      <option value="7"  <?= ($period??'30')==='7' ?'selected':'' ?>>7 ngày gần nhất</option>
      <option value="30" <?= ($period??'30')==='30'?'selected':'' ?>>30 ngày gần nhất</option>
      <option value="90" <?= ($period??'30')==='90'?'selected':'' ?>>90 ngày gần nhất</option>
    </select>
  </form>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card-custom text-center">
      <div style="font-size:.78rem;color:#6b7280;margin-bottom:6px">Doanh thu đã thu</div>
      <div class="revenue-big" style="font-size:1.4rem"><?= number_format($stats['revenue']) ?>đ</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-custom text-center">
      <div style="font-size:.78rem;color:#6b7280;margin-bottom:6px">Chưa thu</div>
      <div style="font-size:1.4rem;font-weight:700;color:#D97706"><?= number_format($stats['pending_revenue']) ?>đ</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-custom text-center">
      <div style="font-size:.78rem;color:#6b7280;margin-bottom:6px">Hóa đơn đã xác nhận</div>
      <div style="font-size:1.4rem;font-weight:700;color:var(--navy)"><?= $stats['paid'] ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card-custom text-center">
      <div style="font-size:.78rem;color:#6b7280;margin-bottom:6px">Trung bình / đơn</div>
      <div style="font-size:1.4rem;font-weight:700;color:#16A34A">
        <?= $stats['paid'] ? number_format($stats['revenue']/$stats['paid']) : 0 ?>đ
      </div>
    </div>
  </div>
</div>

<!-- Biểu đồ doanh thu + paid vs unpaid -->
<div class="row g-3 mb-3">
  <div class="col-md-7">
    <div class="card-custom">
      <div class="section-title">Doanh thu theo ngày (×1000đ) — <?= $period ?> ngày</div>
      <?php if(empty($chart_revenue) || max($chart_revenue)===0): ?>
        <div class="text-center py-4 text-muted">Chưa có dữ liệu</div>
      <?php else: ?>
      <canvas id="revenue-chart" height="140"></canvas>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card-custom">
      <div class="section-title">Đã thu vs Chưa thu 7 ngày (×1000đ)</div>
      <canvas id="pvu-chart" height="140"></canvas>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <!-- Theo phương thức -->
  <div class="col-md-4">
    <div class="card-custom">
      <div class="section-title">Phương thức thanh toán</div>
      <canvas id="method-chart" height="160"></canvas>
      <div class="mt-3">
        <?php foreach($rev_by_method as $m): ?>
        <div style="display:flex;justify-content:space-between;font-size:.82rem;padding:5px 0;border-bottom:1px solid #f3f4f6">
          <span><?= $m['payment_method']==='cash'?'💵 Tiền mặt':'💳 Chuyển khoản' ?></span>
          <div style="text-align:right">
            <strong><?= $m['count'] ?> đơn</strong>
            <div style="font-size:.72rem;color:var(--orange)"><?= number_format($m['total']) ?>đ</div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Theo loại xe -->
  <div class="col-md-4">
    <div class="card-custom">
      <div class="section-title">Doanh thu theo loại xe</div>
      <?php foreach($rev_by_vehicle as $v): ?>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:4px">
          <span><?= htmlspecialchars($v['name']) ?></span>
          <strong><?= number_format($v['total']) ?>đ</strong>
        </div>
        <?php
          $max = max(array_column($rev_by_vehicle,'total')) ?: 1;
          $pct = round($v['total']/$max*100);
        ?>
        <div style="height:6px;background:#f3f4f6;border-radius:3px">
          <div style="height:6px;background:var(--orange);border-radius:3px;width:<?= $pct ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Top khách hàng -->
  <div class="col-md-4">
    <div class="card-custom">
      <div class="section-title">Top khách hàng</div>
      <?php if(empty($top_customers)): ?>
        <div class="text-center text-muted py-3" style="font-size:.83rem">Chưa có dữ liệu</div>
      <?php else: ?>
      <?php foreach($top_customers as $i=>$c): ?>
      <div style="display:flex;align-items:center;gap:8px;padding:7px 0;<?= $i<count($top_customers)-1?'border-bottom:1px solid #f3f4f6':'' ?>">
        <div style="width:22px;height:22px;border-radius:50%;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;flex-shrink:0"><?= $i+1 ?></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.83rem"><?= htmlspecialchars($c['full_name']) ?></div>
          <div style="font-size:.72rem;color:#9ca3af"><?= $c['total_invoices'] ?> hóa đơn</div>
        </div>
        <div style="font-weight:700;color:var(--orange);font-size:.82rem"><?= number_format($c['total_spent']) ?>đ</div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Hóa đơn lớn chưa thu -->
<?php if(!empty($big_unpaid)): ?>
<div class="card-custom">
  <div class="section-title">Hóa đơn lớn chưa thu</div>
  <div class="table-responsive">
    <table class="table mb-0" style="font-size:.83rem">
      <thead><tr><th>Mã HĐ</th><th>Khách hàng</th><th>Hàng hóa</th><th>Trạng thái đơn</th><th>Ngày tạo</th><th style="text-align:right">Số tiền</th></tr></thead>
      <tbody>
      <?php
      $sl=['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','assigned'=>'Đã phân công','picked_up'=>'Đã nhận','in_transit'=>'Đang giao','delivered'=>'Đã giao','failed'=>'Thất bại'];
      foreach($big_unpaid as $inv): ?>
      <tr>
        <td><strong>#<?= $inv['id'] ?></strong></td>
        <td><?= htmlspecialchars($inv['customer_name']) ?></td>
        <td><?= htmlspecialchars($inv['cargo_name']) ?></td>
        <td><span style="font-size:.75rem;color:#6b7280"><?= $sl[$inv['order_status']]??$inv['order_status'] ?></span></td>
        <td style="color:#9ca3af"><?= date('d/m/Y', strtotime($inv['created_at'])) ?></td>
        <td style="text-align:right;font-weight:700;color:#D97706"><?= number_format($inv['total_amount']) ?>đ</td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Confirm Modal (cho thao tác Hủy thanh toán) -->
<div class="confirm-overlay" id="confirm-overlay">
  <div class="confirm-box">
    <div class="confirm-icon" id="confirm-icon"></div>
    <h5 id="confirm-title"></h5>
    <p id="confirm-desc"></p>
    <div class="confirm-btns">
      <button class="btn-cancel-modal" onclick="closeConfirm()">Hủy</button>
      <button id="confirm-ok-btn" onclick="submitConfirm()" style="border:none;border-radius:10px;padding:10px 28px;font-size:.92rem;font-weight:600;cursor:pointer;color:#fff;">Xác nhận</button>
    </div>
  </div>
</div>

<!-- Xác nhận đã nhận tiền (có ghi chú) -->
<div class="confirm-overlay" id="approve-overlay">
  <div class="confirm-box" style="max-width:460px;text-align:left">
    <h5 style="text-align:center;color:var(--navy)">
      <i class="bi bi-check-circle text-success me-2"></i>Xác nhận đã nhận tiền
    </h5>
    <p id="approve-desc" style="text-align:center"></p>
    <form id="approve-form" method="POST" action="index.php?page=accountant_dashboard&action=invoices">
      <input type="hidden" name="act" value="confirm_payment">
      <input type="hidden" name="invoice_id" id="approve-invoice-id" value="">
      <label class="form-label" style="font-size:.85rem;font-weight:600">Ghi chú đối chiếu (tùy chọn)</label>
      <textarea name="accountant_note" class="form-control" rows="2" placeholder="VD: Đã đối chiếu mã GD trên sao kê Vietcombank ngày 20/05; hoặc nhận đủ tiền mặt từ tài xế"></textarea>
      <div style="font-size:.72rem;color:#6b7280;margin-top:6px">
        <i class="bi bi-info-circle"></i> Sau khi xác nhận, hóa đơn chuyển sang "Đã thanh toán" và tính vào doanh thu.
      </div>
      <div class="confirm-btns" style="margin-top:18px">
        <button type="button" class="btn-cancel-modal" onclick="closeApprove()">Hủy</button>
        <button type="submit" class="btn-green" style="padding:10px 22px"><i class="bi bi-check-lg me-1"></i>Xác nhận đã nhận tiền</button>
      </div>
    </form>
  </div>
</div>

<!-- Từ chối báo cáo thanh toán (bắt buộc nhập lý do) -->
<div class="confirm-overlay" id="reject-overlay">
  <div class="confirm-box" style="max-width:460px;text-align:left">
    <h5 style="text-align:center;color:#991B1B">
      <i class="bi bi-x-circle text-danger me-2"></i>Từ chối báo cáo thanh toán
    </h5>
    <p style="text-align:center;font-size:.85rem;color:#6b7280">Tài xế sẽ thấy lý do và phải báo cáo lại.</p>
    <form id="reject-form" method="POST" action="index.php?page=accountant_dashboard&action=invoices">
      <input type="hidden" name="act" value="reject_payment">
      <input type="hidden" name="invoice_id" id="reject-invoice-id" value="">
      <label class="form-label" style="font-size:.85rem;font-weight:600">Lý do từ chối <span class="text-danger">*</span></label>
      <textarea name="reject_reason" class="form-control" rows="3" required
                placeholder="VD: Không tìm thấy GD với mã FT2026XXX trong sao kê; hoặc tài xế nộp thiếu 100k"></textarea>
      <div class="confirm-btns" style="margin-top:18px">
        <button type="button" class="btn-cancel-modal" onclick="closeReject()">Hủy</button>
        <button type="submit" class="btn-gray" style="background:#DC2626;padding:10px 22px"><i class="bi bi-x-lg me-1"></i>Từ chối báo cáo</button>
      </div>
    </form>
  </div>
</div>

</div><!-- .main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var _confirmForm = null;

function showConfirm(form, type) {
  _confirmForm = form;
  var configs = {
    confirm: { icon:'💰', bg:'#DCFCE7', title:'Xác nhận thanh toán?',    desc:'Xác nhận đã nhận được tiền từ khách hàng.',      color:'#16A34A' },
    cancel:  { icon:'↩️', bg:'#FEF3C7', title:'Hủy xác nhận thanh toán?', desc:'Hóa đơn sẽ chuyển về trạng thái chưa thanh toán.', color:'#D97706' },
  };
  var cfg = configs[type] || configs.confirm;
  document.getElementById('confirm-icon').textContent      = cfg.icon;
  document.getElementById('confirm-icon').style.background = cfg.bg;
  document.getElementById('confirm-title').textContent     = cfg.title;
  document.getElementById('confirm-desc').textContent      = cfg.desc;
  document.getElementById('confirm-ok-btn').style.background = cfg.color;
  document.getElementById('confirm-overlay').classList.add('show');
}
function closeConfirm() {
  document.getElementById('confirm-overlay').classList.remove('show');
  _confirmForm = null;
}
function submitConfirm() {
  if (_confirmForm) _confirmForm.submit();
  closeConfirm();
}
document.getElementById('confirm-overlay').addEventListener('click', function(e){
  if (e.target === this) closeConfirm();
});

// === Modal Xác nhận đã nhận tiền ===
function openConfirmInv(invoiceId, method) {
  document.getElementById('approve-invoice-id').value = invoiceId;
  var desc = method === 'transfer'
    ? 'Bạn xác nhận đã thấy giao dịch chuyển khoản trong sao kê ngân hàng?'
    : 'Bạn xác nhận đã nhận đủ tiền mặt từ tài xế (đã nộp két)?';
  document.getElementById('approve-desc').textContent = desc;
  document.getElementById('approve-form').reset();
  document.getElementById('approve-invoice-id').value = invoiceId;
  document.getElementById('approve-overlay').classList.add('show');
}
function closeApprove() {
  document.getElementById('approve-overlay').classList.remove('show');
}
document.getElementById('approve-overlay').addEventListener('click', function(e){
  if (e.target === this) closeApprove();
});

// === Modal Từ chối báo cáo ===
function openRejectInv(invoiceId) {
  document.getElementById('reject-form').reset();
  document.getElementById('reject-invoice-id').value = invoiceId;
  document.getElementById('reject-overlay').classList.add('show');
}
function closeReject() {
  document.getElementById('reject-overlay').classList.remove('show');
}
document.getElementById('reject-overlay').addEventListener('click', function(e){
  if (e.target === this) closeReject();
});
</script>
<?php if($action==='report'): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  Chart.defaults.font.family = "'Segoe UI', sans-serif";
  Chart.defaults.color = '#6b7280';

  // Biểu đồ doanh thu theo ngày
  var revEl = document.getElementById('revenue-chart');
  if(revEl){
    new Chart(revEl, {
      type: 'line',
      data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
          label: 'Doanh thu (×1000đ)',
          data: <?= json_encode($chart_revenue) ?>,
          backgroundColor: 'rgba(249,115,22,.1)',
          borderColor: '#F97316',
          borderWidth: 2,
          pointBackgroundColor: '#F97316',
          pointRadius: 3,
          fill: true,
          tension: 0.4,
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  // Biểu đồ paid vs unpaid
  var pvuEl = document.getElementById('pvu-chart');
  if(pvuEl){
    new Chart(pvuEl, {
      type: 'bar',
      data: {
        labels: <?= json_encode($pvu_labels) ?>,
        datasets: [
          {
            label: 'Đã thu',
            data: <?= json_encode($pvu_paid) ?>,
            backgroundColor: 'rgba(34,197,94,.7)',
            borderRadius: 4,
          },
          {
            label: 'Chưa thu',
            data: <?= json_encode($pvu_unpaid) ?>,
            backgroundColor: 'rgba(249,115,22,.5)',
            borderRadius: 4,
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position:'top', labels:{ boxWidth:12, font:{ size:11 } } } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  // Biểu đồ tròn phương thức
  var methodEl = document.getElementById('method-chart');
  if(methodEl){
    new Chart(methodEl, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_map(fn($m)=>$m['payment_method']==='cash'?'Tiền mặt':'Chuyển khoản', $rev_by_method)) ?>,
        datasets: [{
          data: <?= json_encode(array_column($rev_by_method,'total')) ?>,
          backgroundColor: ['#F97316','#3B82F6'],
          borderWidth: 2,
          borderColor: '#fff'
        }]
      },
      options: {
        responsive: true,
        cutout: '60%',
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: function(ctx){ return ctx.label+': '+Number(ctx.parsed).toLocaleString('vi-VN')+'đ'; } } }
        }
      }
    });
  }
});
</script>
<?php endif; ?>
</body>
</html>