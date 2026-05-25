<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tài xế – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css"/>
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
    .stat-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;align-items:center;gap:14px;cursor:pointer;text-decoration:none;transition:transform .2s;}
    .stat-card:hover{transform:translateY(-2px);}
    .stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
    .stat-card h3{font-size:1.6rem;font-weight:700;margin:0;color:var(--navy);}
    .stat-card p{margin:0;font-size:.82rem;color:#6b7280;}
    .card-custom{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:22px;}
    .btn-orange{background:var(--orange);border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-orange:hover{background:#EA6A0A;color:#fff;}
    .btn-navy{background:var(--navy);border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-navy:hover{background:var(--navy-dark);color:#fff;}
    .form-label{font-size:.83rem;font-weight:600;color:#374151;margin-bottom:5px;}
    .form-control,.form-select{border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 13px;font-size:.9rem;transition:border-color .2s;}
    .form-control:focus,.form-select:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,.1);}
    .section-title{font-size:.75rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.07em;margin:16px 0 12px;display:flex;align-items:center;gap:8px;}
    .section-title::after{content:'';flex:1;height:1px;background:#f0f0f0;}
    .badge-status{padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .s-assigned{background:#EDE9FE;color:#5B21B6;}
    .s-picked_up{background:#FFF7ED;color:#C2410C;}
    .s-in_transit{background:#FEF3C7;color:#92400E;}
    .s-delivered{background:#DCFCE7;color:#15803D;}
    .s-failed{background:#FEE2E2;color:#991B1B;}
    .alert{border-radius:10px;font-size:.87rem;padding:10px 14px;}
    #detail-map{height:250px;border-radius:12px;border:1.5px solid #e5e7eb;z-index:1;}
    .order-card{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:18px 20px;margin-bottom:12px;display:flex;align-items:center;gap:16px;text-decoration:none;transition:all .2s;border-left:4px solid transparent;}
    .order-card:hover{transform:translateX(4px);border-left-color:var(--orange);}
    .order-card.active-order{border-left-color:var(--orange);}
    .order-num{font-size:1.1rem;font-weight:700;color:var(--navy);}
    .order-meta{font-size:.8rem;color:#9ca3af;}
    .timeline{position:relative;padding-left:24px;}
    .timeline::before{content:'';position:absolute;left:7px;top:0;bottom:0;width:2px;background:#f0f0f0;}
    .timeline-item{position:relative;margin-bottom:14px;}
    .timeline-dot{position:absolute;left:-20px;top:4px;width:10px;height:10px;border-radius:50%;background:var(--orange);border:2px solid #fff;box-shadow:0 0 0 2px var(--orange);}
    .timeline-time{font-size:.72rem;color:#9ca3af;}
    .timeline-content{font-size:.85rem;color:#374151;}
    .status-flow{display:flex;align-items:center;gap:0;margin-bottom:20px;overflow-x:auto;}
    .status-step{flex:1;text-align:center;padding:10px 6px;font-size:.75rem;font-weight:600;color:#9ca3af;position:relative;}
    .status-step.done{color:#16A34A;}
    .status-step.current{color:var(--orange);}
    .status-step .dot{width:24px;height:24px;border-radius:50%;background:#e5e7eb;display:flex;align-items:center;justify-content:center;margin:0 auto 6px;font-size:.75rem;}
    .status-step.done .dot{background:#DCFCE7;color:#16A34A;}
    .status-step.current .dot{background:#FFF7ED;color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,.2);}
    .status-step::after{content:'';position:absolute;top:21px;left:calc(50% + 12px);right:calc(-50% + 12px);height:2px;background:#e5e7eb;z-index:0;}
    .status-step:last-child::after{display:none;}
    .status-step.done::after{background:#16A34A;}
    .fee-box{background:linear-gradient(135deg,#FFF7ED,#FFFBF5);border:1.5px solid #FED7AA;border-radius:12px;padding:14px 18px;}
    .pay-paid{background:#DCFCE7;color:#15803D;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .pay-unpaid{background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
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
    .btn-confirm-modal{color:#fff;}
  </style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Tài xế</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=driver_dashboard" class="<?= $action==='dashboard'?'active':'' ?>">
      <i class="bi bi-grid-1x2"></i> Tổng quan
    </a>
    <a href="index.php?page=driver_dashboard&action=orders" class="<?= $action==='orders'?'active':'' ?>">
      <i class="bi bi-list-ul"></i> Đơn được phân công
    </a>
    <a href="index.php?page=driver_dashboard&action=orders&status=assigned" class="<?= ($action==='orders'&&($filter_status??'')==='assigned')?'active':'' ?>">
      <i class="bi bi-hourglass-split"></i> Chờ nhận hàng
      <?php if($stats['assigned']>0): ?><span style="background:var(--orange);color:#fff;border-radius:10px;padding:1px 7px;font-size:.7rem;margin-left:auto"><?= $stats['assigned'] ?></span><?php endif; ?>
    </a>
    <a href="index.php?page=driver_dashboard&action=orders&status=in_transit" class="<?= ($action==='orders'&&($filter_status??'')==='in_transit')?'active':'' ?>">
      <i class="bi bi-truck"></i> Đang vận chuyển
    </a>
    <a href="index.php?page=driver_dashboard&action=notifications" class="<?= $action==='notifications'?'active':'' ?>">
      <i class="bi bi-bell"></i> Thông báo
      <?php if($unread_count>0): ?>
        <span style="background:#DC2626;color:#fff;border-radius:10px;padding:1px 7px;font-size:.7rem;margin-left:auto"><?= $unread_count ?></span>
      <?php endif; ?>
    </a>
  </div>
  <div class="sidebar-footer">
    <div id="gps-status" style="padding:8px 0 10px;font-size:.75rem;color:rgba(255,255,255,.5);display:flex;align-items:center;gap:6px">
      <span id="gps-dot" style="width:8px;height:8px;border-radius:50%;background:#6b7280;flex-shrink:0"></span>
      <span id="gps-text">Đang xác định vị trí...</span>
    </div>
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>

<div class="main">
<?php if($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$sl_map=[
  'assigned'=>['Đã phân công','s-assigned'],
  'picked_up'=>['Đã nhận hàng','s-picked_up'],
  'in_transit'=>['Đang vận chuyển','s-in_transit'],
  'delivered'=>['Đã giao','s-delivered'],
  'failed'=>['Thất bại','s-failed'],
  'pending'=>['Chờ duyệt',''],
  'approved'=>['Đã duyệt',''],
  'rejected'=>['Từ chối','']
];
?>

<?php if($action==='dashboard'): ?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h4>
    <p>Quản lý đơn hàng được phân công</p>
  </div>
  <?php if($unread_count > 0): ?>
  <a href="index.php?page=driver_dashboard&action=notifications"
     style="background:#FEE2E2;color:#DC2626;padding:8px 14px;border-radius:10px;text-decoration:none;font-size:.85rem;font-weight:600;display:flex;align-items:center;gap:6px">
    <i class="bi bi-bell-fill"></i> <?= $unread_count ?> thông báo mới
  </a>
  <?php endif; ?>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <a href="index.php?page=driver_dashboard&action=orders&status=assigned" class="stat-card">
      <div class="stat-icon" style="background:#EDE9FE"><i class="bi bi-hourglass-split" style="color:#7C3AED"></i></div>
      <div><h3><?= $stats['assigned'] ?></h3><p>Chờ nhận hàng</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=driver_dashboard&action=orders&status=in_transit" class="stat-card">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-truck" style="color:var(--orange)"></i></div>
      <div><h3><?= $stats['transit'] ?></h3><p>Đang vận chuyển</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=driver_dashboard&action=orders&status=delivered" class="stat-card">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $stats['delivered'] ?></h3><p>Đã giao thành công</p></div>
    </a>
  </div>
  <div class="col-md-3">
    <a href="index.php?page=driver_dashboard&action=orders&status=failed" class="stat-card">
      <div class="stat-icon" style="background:#FEE2E2"><i class="bi bi-x-circle" style="color:#DC2626"></i></div>
      <div><h3><?= $stats['failed'] ?></h3><p>Giao thất bại</p></div>
    </a>
  </div>
</div>

<?php
$active = array_filter($orders, fn($o)=>in_array($o['status'],['assigned','picked_up','in_transit']));
if(!empty($active)):
?>
<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Cần xử lý ngay</strong>
  </div>
  <?php foreach(array_slice($active,0,5) as $o):
    [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
  ?>
  <a href="index.php?page=driver_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="order-card active-order">
    <div style="width:44px;height:44px;background:#FFF7ED;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="bi bi-box-seam" style="color:var(--orange);font-size:1.2rem"></i>
    </div>
    <div style="flex:1">
      <div class="d-flex justify-content-between align-items-center">
        <div class="order-num">#<?= $o['id'] ?> — <?= htmlspecialchars($o['cargo_name']) ?></div>
        <span class="badge-status <?= $cls ?>"><?= $lb ?></span>
      </div>
      <div class="order-meta mt-1">
        <i class="bi bi-geo-alt text-success me-1"></i><?= htmlspecialchars(substr($o['pickup_address'],0,40)) ?>...
        <span class="mx-2">→</span>
        <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars(substr($o['delivery_address'],0,40)) ?>...
      </div>
    </div>
    <i class="bi bi-chevron-right text-muted"></i>
  </a>
  <?php endforeach; ?>
</div>
<?php else: ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-check2-all" style="font-size:3rem;color:#d1d5db"></i>
  <p class="mt-3 text-muted">Không có đơn hàng nào cần xử lý</p>
</div>
<?php endif; ?>

<?php if(!empty($route_suggestion)): ?>
<div class="card-custom mt-3">
  <?php if($route_plan): ?>
  <div style="background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:8px;padding:8px 12px;margin-bottom:12px;font-size:.82rem;color:#1E40AF;display:flex;align-items:center;gap:8px">
    <i class="bi bi-person-check-fill"></i>
    <div>
      <strong>Lộ trình do Điều phối viên chỉ định</strong> — Phương án <?= ['A'=>'Khoảng cách','B'=>'Chi phí','C'=>'Thời gian'][$route_plan['plan_type']] ?? $route_plan['plan_type'] ?>
      <span style="color:#6b7280;margin-left:6px"><?= date('d/m H:i', strtotime($route_plan['created_at'])) ?></span>
      <?php if($route_plan['note']): ?>
        <div style="color:#374151;margin-top:2px"><?= htmlspecialchars($route_plan['note']) ?></div>
      <?php endif; ?>
    </div>
  </div>
  <?php else: ?>
  <div style="background:#FFF7ED;border:1.5px solid #FED7AA;border-radius:8px;padding:8px 12px;margin-bottom:12px;font-size:.82rem;color:#92400E;display:flex;align-items:center;gap:8px">
    <i class="bi bi-cpu"></i>
    <div><strong>Lộ trình tự tính</strong> — Hệ thống tự tối ưu theo vị trí GPS của bạn</div>
  </div>
  <?php endif; ?>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <strong style="color:var(--navy)"><i class="bi bi-signpost-split me-2" style="color:var(--orange)"></i>Lộ trình giao hàng tối ưu</strong>
      <div style="font-size:.75rem;color:#6b7280;margin-top:2px">
        <?php if($route_start && $route_start['label'] === 'GPS thực tế'): ?>
          <i class="bi bi-geo-fill text-success me-1"></i>Tính từ vị trí GPS thực tế của bạn
        <?php else: ?>
          <i class="bi bi-geo me-1"></i>Tính từ điểm nhận hàng đầu tiên
        <?php endif; ?>
      </div>
    </div>
    <span style="background:#FFF7ED;color:var(--orange);padding:4px 10px;border-radius:20px;font-size:.78rem;font-weight:600">
      <?= count($route_suggestion) ?> điểm giao
    </span>
  </div>

  <div class="row g-3">
    <div class="col-md-5">
      <?php if($route_start): ?>
      <div style="display:flex;align-items:flex-start;gap:10px;padding:10px 12px;background:#f8fafc;border-radius:10px;margin-bottom:8px;border:1.5px solid #e2e8f0">
        <div style="width:28px;height:28px;border-radius:50%;background:#1A3C5E;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0">S</div>
        <div>
          <div style="font-weight:600;font-size:.85rem">Vị trí hiện tại</div>
          <div style="font-size:.73rem;color:#9ca3af"><?= htmlspecialchars(mb_substr($route_start['label'],0,55)) ?></div>
        </div>
      </div>
      <?php endif; ?>

      <?php foreach($route_suggestion as $idx => $r): ?>
      <a href="index.php?page=driver_dashboard&action=order_detail&id=<?= $r['id'] ?>"
         style="display:flex;align-items:flex-start;gap:10px;padding:12px;background:#fff;border-radius:10px;margin-bottom:8px;border:1.5px solid #e5e7eb;text-decoration:none;transition:all .15s"
         onmouseover="this.style.borderColor='var(--orange)'" onmouseout="this.style.borderColor='#e5e7eb'">
        <div style="width:28px;height:28px;border-radius:50%;background:#FFF7ED;color:var(--orange);display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:700;flex-shrink:0;border:1.5px solid #FED7AA"><?= $idx+1 ?></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.88rem;color:var(--navy)">#<?= $r['id'] ?> — <?= htmlspecialchars($r['cargo_name']) ?></div>
          <div style="font-size:.75rem;color:#9ca3af;margin-top:2px">
            <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars(mb_substr($r['delivery_address'],0,50)) ?>
          </div>
          <div style="font-size:.75rem;margin-top:2px">
            <span class="badge-status <?= ['assigned'=>'s-assigned','picked_up'=>'s-picked_up','in_transit'=>'s-in_transit'][$r['status']]??'' ?>"><?= ['assigned'=>'Chờ nhận','picked_up'=>'Đã nhận','in_transit'=>'Đang giao'][$r['status']]??$r['status'] ?></span>
            <span style="color:var(--orange);font-weight:600;margin-left:8px"><?= number_format($r['total_amount']) ?>đ</span>
          </div>
        </div>
        <i class="bi bi-chevron-right text-muted" style="margin-top:4px"></i>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="col-md-7">
      <div id="route-map" style="height:320px;border-radius:12px;border:1.5px solid #e5e7eb"></div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php elseif($action==='notifications'): ?>
<div class="page-header"><h4>Thông báo</h4><p><?= $unread_count ?> chưa đọc</p></div>
<?php if(empty($notifications)): ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-bell-slash" style="font-size:3rem;color:#d1d5db"></i>
  <p class="mt-3 text-muted">Chưa có thông báo nào</p>
</div>
<?php else: ?>
<?php foreach($notifications as $n):
  $icons = ['new_order'=>'bi-box-seam','route_plan'=>'bi-signpost-split','incident'=>'bi-exclamation-triangle','system'=>'bi-info-circle'];
  $colors = ['new_order'=>'#2563EB','route_plan'=>'#16A34A','incident'=>'#D97706','system'=>'#6b7280'];
  $icon  = $icons[$n['type']] ?? 'bi-bell';
  $color = $colors[$n['type']] ?? '#6b7280';
?>
<div class="card-custom mb-2" style="border-left:4px solid <?= $color ?>;<?= !$n['is_read']?'background:#fafafa':'' ?>">
  <div class="d-flex align-items-start gap-3">
    <div style="width:38px;height:38px;background:<?= $color ?>22;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="bi <?= $icon ?>" style="color:<?= $color ?>;font-size:1.1rem"></i>
    </div>
    <div style="flex:1">
      <div style="font-weight:<?= !$n['is_read']?'700':'600' ?>;font-size:.88rem;color:var(--navy)"><?= htmlspecialchars($n['title']) ?></div>
      <div style="font-size:.82rem;color:#6b7280;margin-top:2px"><?= htmlspecialchars($n['message']) ?></div>
      <div style="font-size:.73rem;color:#9ca3af;margin-top:4px"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></div>
    </div>
    <?php if($n['order_id']): ?>
    <a href="index.php?page=driver_dashboard&action=order_detail&id=<?= $n['order_id'] ?>" class="btn-orange" style="padding:5px 12px;font-size:.78rem;flex-shrink:0">Xem đơn</a>
    <?php endif; ?>
    <?php if(!$n['is_read']): ?>
    <span style="width:8px;height:8px;background:#DC2626;border-radius:50%;flex-shrink:0;margin-top:6px"></span>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php elseif($action==='orders'): ?>
<div class="page-header">
  <h4>Đơn được phân công</h4>
  <p><?= count($orders) ?> đơn <?= $filter_status ? '('.$sl_map[$filter_status][0].')' : '' ?></p>
</div>

<?php if(empty($orders)): ?>
<div class="card-custom text-center py-5">
  <i class="bi bi-inbox" style="font-size:3rem;color:#d1d5db"></i>
  <p class="mt-3 text-muted">Không có đơn hàng nào</p>
</div>
<?php else: ?>
<?php foreach($orders as $o):
  [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
?>
<a href="index.php?page=driver_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="order-card <?= in_array($o['status'],['assigned','picked_up','in_transit'])?'active-order':'' ?>">
  <div style="width:44px;height:44px;background:#F1F5F9;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
    <i class="bi bi-box-seam" style="color:var(--navy);font-size:1.2rem"></i>
  </div>
  <div style="flex:1">
    <div class="d-flex justify-content-between align-items-center">
      <div class="order-num">#<?= $o['id'] ?> — <?= htmlspecialchars($o['cargo_name']) ?> <span style="font-size:.82rem;color:#9ca3af;font-weight:400"><?= $o['cargo_weight'] ?>kg</span></div>
      <span class="badge-status <?= $cls ?>"><?= $lb ?></span>
    </div>
    <div class="order-meta mt-1">
      <i class="bi bi-geo-alt text-success me-1"></i><?= htmlspecialchars(substr($o['pickup_address'],0,45)) ?>...
      <span class="mx-2">→</span>
      <i class="bi bi-geo-alt text-danger me-1"></i><?= htmlspecialchars(substr($o['delivery_address'],0,45)) ?>...
    </div>
    <div class="order-meta mt-1">
      <i class="bi bi-person me-1"></i><?= htmlspecialchars($o['customer_name']) ?>
      <span class="mx-2">·</span>
      <i class="bi bi-truck me-1"></i><?= htmlspecialchars($o['license_plate']) ?>
      <span class="mx-2">·</span>
      <span style="color:var(--orange);font-weight:600"><?= number_format($o['total_amount']) ?>đ</span>
    </div>
  </div>
  <i class="bi bi-chevron-right text-muted"></i>
</a>
<?php endforeach; ?>
<?php endif; ?>

<?php elseif($action==='order_detail' && $order_detail):
  $o=$order_detail;
  [$lb,$cls]=$sl_map[$o['status']]??[$o['status'],''];
  $flow=['assigned'=>0,'picked_up'=>1,'in_transit'=>2,'delivered'=>3];
  $cur=$flow[$o['status']]??-1;
?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Đơn #<?= $o['id'] ?> <span class="badge-status <?= $cls ?> ms-2"><?= $lb ?></span></h4>
    <p><?= htmlspecialchars($o['cargo_name']) ?> — <?= $o['cargo_weight'] ?>kg</p>
  </div>
  <a href="index.php?page=driver_dashboard&action=orders" class="btn-navy"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>

<?php if($o['status']!=='failed'): ?>
<div class="card-custom mb-3">
  <div class="status-flow">
    <?php
    $steps=[
      ['assigned','Đã phân công','person-check'],
      ['picked_up','Đã nhận hàng','box-seam'],
      ['in_transit','Đang vận chuyển','truck'],
      ['delivered','Đã giao','check-circle']
    ];
    foreach($steps as $idx=>[$sv,$sl,$icon]):
      $cls2 = $idx<$cur?'done':($idx===$cur?'current':'');
    ?>
    <div class="status-step <?= $cls2 ?>">
      <div class="dot"><i class="bi bi-<?= $icon ?>"></i></div>
      <?= $sl ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-7">
    <div class="card-custom mb-3">
      <div class="section-title">Thông tin đơn hàng</div>
      <div class="row g-2" style="font-size:.88rem">
        <div class="col-6">
          <span class="text-muted">Khách hàng</span>
          <div class="fw-bold"><?= htmlspecialchars($o['customer_name']) ?></div>
          <div style="font-size:.78rem;color:#9ca3af"><?= htmlspecialchars($o['customer_phone']??'') ?></div>
        </div>
        <div class="col-6">
          <span class="text-muted">Phương tiện</span>
          <div class="fw-bold"><?= htmlspecialchars($o['license_plate']) ?></div>
          <div style="font-size:.78rem;color:#9ca3af"><?= htmlspecialchars($o['vehicle_type']) ?></div>
        </div>
        <div class="col-12 mt-2">
          <span class="text-muted">Điểm nhận hàng</span>
          <div class="d-flex gap-2 mt-1"><i class="bi bi-geo-alt-fill text-success"></i><div><?= htmlspecialchars($o['pickup_address']) ?></div></div>
        </div>
        <div class="col-12">
          <span class="text-muted">Điểm giao hàng</span>
          <div class="d-flex gap-2 mt-1"><i class="bi bi-geo-alt-fill text-danger"></i><div><?= htmlspecialchars($o['delivery_address']) ?></div></div>
        </div>
        <?php if($o['assign_note']): ?>
        <div class="col-12">
          <div class="alert alert-info mb-0" style="font-size:.83rem;padding:8px 12px">
            <i class="bi bi-info-circle me-2"></i><strong>Ghi chú từ điều phối:</strong> <?= htmlspecialchars($o['assign_note']) ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card-custom mb-3">
      <div class="section-title">Lộ trình</div>
      <div id="detail-map"></div>
      <div class="mt-2 d-flex justify-content-between" style="font-size:.8rem;color:#9ca3af">
        <span><i class="bi bi-signpost me-1"></i><?= number_format($o['distance_km'],1) ?> km</span>
        <a href="https://www.openstreetmap.org/directions?from=<?= $o['pickup_lat'] ?>,<?= $o['pickup_lng'] ?>&to=<?= $o['delivery_lat'] ?>,<?= $o['delivery_lng'] ?>" target="_blank" style="color:var(--orange);text-decoration:none">
          <i class="bi bi-box-arrow-up-right me-1"></i>Mở chỉ đường
        </a>
      </div>
    </div>

    <?php if(!empty($status_logs)): ?>
    <div class="card-custom">
      <div class="section-title">Lịch sử</div>
      <div class="timeline">
        <?php foreach($status_logs as $log):
          [$lb2]=$sl_map[$log['new_status']]??[$log['new_status']];
        ?>
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-time"><?= date('d/m/Y H:i',strtotime($log['created_at'])) ?> — <?= htmlspecialchars($log['full_name']) ?></div>
          <div class="timeline-content"><?= $lb2 ?><?php if($log['note']): ?> <span class="text-muted">— <?= htmlspecialchars($log['note']) ?></span><?php endif; ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-md-5">
    <?php if(in_array($o['status'],['assigned','picked_up','in_transit'])): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Cập nhật trạng thái</div>
      <?php
      $next_actions=[];
      if($o['status']==='assigned') $next_actions=[['picked_up','Xác nhận đã nhận hàng','check-circle','btn-navy']];
      if($o['status']==='picked_up') $next_actions=[['in_transit','Bắt đầu vận chuyển','truck','btn-orange']];
      if($o['status']==='in_transit') $next_actions=[
        ['delivered','Giao hàng thành công','check-circle-fill','btn-green'],
        ['failed','Giao hàng thất bại','x-circle','btn-red'],
      ];
      ?>

      <?php foreach($next_actions as [$sv,$sl,$icon,$btnCls]): ?>
      <form method="POST" action="index.php?page=driver_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="mb-2">
        <input type="hidden" name="act" value="update_status">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <input type="hidden" name="new_status" value="<?= $sv ?>">

        <?php if(in_array($sv,['delivered','failed'])): ?>
        <div class="mb-2">
          <textarea name="note" class="form-control" rows="2" placeholder="Ghi chú thêm (tùy chọn)..."></textarea>
        </div>
        <?php endif; ?>

        <button
          type="button"
          class="<?= $btnCls ?> w-100"
          style="justify-content:center;border-radius:10px;padding:10px;font-size:.9rem;font-weight:600;border:none;color:#fff;cursor:pointer;background:<?= $btnCls==='btn-navy'?'var(--navy)':($btnCls==='btn-orange'?'var(--orange)':($btnCls==='btn-green'?'#16A34A':'#DC2626')) ?>"
          onclick="showConfirm(this.closest('form'), '<?= $sv ?>')"
        >
          <i class="bi bi-<?= $icon ?> me-2"></i><?= $sl ?>
        </button>
      </form>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php
      $ps = $o['payment_status'] ?? 'unpaid';
      $can_report = $o['status'] === 'delivered' && in_array($ps, ['unpaid','rejected'], true);
      $awaiting   = in_array($ps, ['cash_collected','transfer_pending'], true);
    ?>

    <?php if($can_report): ?>
    <div class="card-custom mb-3">
      <div class="section-title">
        <i class="bi bi-cash-stack me-1"></i>Báo cáo thanh toán
        <?php if($ps==='rejected'): ?>
          <span style="background:#FEE2E2;color:#991B1B;padding:2px 8px;border-radius:20px;font-size:.7rem;margin-left:6px">Bị từ chối — báo lại</span>
        <?php endif; ?>
      </div>

      <?php if($ps==='rejected' && !empty($o['accountant_note'])): ?>
      <div class="alert" style="background:#FEF2F2;border:1.5px solid #FCA5A5;border-radius:8px;padding:10px 12px;margin-bottom:12px;font-size:.82rem;color:#991B1B">
        <strong><i class="bi bi-x-circle me-1"></i>Lý do kế toán từ chối:</strong>
        <div style="margin-top:2px"><?= htmlspecialchars($o['accountant_note']) ?></div>
      </div>
      <?php endif; ?>

      <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:8px;padding:8px 12px;margin-bottom:12px;font-size:.78rem;color:#92400E">
        <i class="bi bi-info-circle me-1"></i>
        Tài xế chỉ <strong>báo cáo</strong> đã thu/khách báo chuyển. Kế toán sẽ đối chiếu sao kê/quỹ trước khi xác nhận paid.
      </div>

      <form method="POST" action="index.php?page=driver_dashboard&action=order_detail&id=<?= $o['id'] ?>" id="pay-form-<?= $o['id'] ?>" onsubmit="return validatePay(<?= $o['id'] ?>)">
        <input type="hidden" name="act" value="report_payment">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Hình thức thanh toán thực tế</label>
          <div class="d-flex gap-2">
            <label style="flex:1;border:1.5px solid #e5e7eb;border-radius:10px;padding:10px;cursor:pointer;text-align:center;font-size:.88rem;transition:all .2s" id="lbl-cash-<?= $o['id'] ?>">
              <input type="radio" name="payment_method" value="cash" style="display:none" onchange="selectPay(<?= $o['id'] ?>,'cash')" <?= ($o['payment_method']??'')==='cash'?'checked':'' ?>>
              <i class="bi bi-cash-coin d-block mb-1" style="font-size:1.3rem"></i>Tiền mặt
            </label>
            <label style="flex:1;border:1.5px solid #e5e7eb;border-radius:10px;padding:10px;cursor:pointer;text-align:center;font-size:.88rem;transition:all .2s" id="lbl-transfer-<?= $o['id'] ?>">
              <input type="radio" name="payment_method" value="transfer" style="display:none" onchange="selectPay(<?= $o['id'] ?>,'transfer')" <?= ($o['payment_method']??'')==='transfer'?'checked':'' ?>>
              <i class="bi bi-credit-card d-block mb-1" style="font-size:1.3rem"></i>Chuyển khoản
            </label>
          </div>
        </div>

        <div class="mb-3" id="ref-row-<?= $o['id'] ?>" style="display:none">
          <label class="form-label">Mã giao dịch / Nội dung chuyển khoản <span class="text-danger">*</span></label>
          <input type="text" name="transfer_reference" class="form-control"
                 placeholder="VD: FT2026XXX hoặc 'KH Nguyễn Văn A CK đơn #<?= $o['id'] ?>'"
                 value="<?= htmlspecialchars($o['transfer_reference']??'') ?>">
          <div style="font-size:.7rem;color:#9ca3af;margin-top:4px">
            Kế toán dùng mã này để đối chiếu với sao kê ngân hàng.
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Ghi chú (tùy chọn)</label>
          <textarea name="driver_note" class="form-control" rows="2"
                    placeholder="VD: Khách bảo đã CK lúc 14h, hoặc khách trả thiếu 50k..."><?= htmlspecialchars($o['driver_note']??'') ?></textarea>
        </div>

        <button type="submit" class="btn-orange w-100" style="justify-content:center">
          <i class="bi bi-send-check"></i> Gửi báo cáo cho kế toán
        </button>
      </form>
    </div>
    <?php elseif($awaiting): ?>
    <div class="card-custom mb-3" style="border-left:3px solid #D97706;background:#FFFBEB">
      <div class="section-title" style="color:#92400E">
        <i class="bi bi-hourglass-split me-1"></i>Đã báo cáo — chờ kế toán xác nhận
      </div>
      <div style="font-size:.85rem">
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Hình thức</span>
          <strong><?= $o['payment_method']==='cash'?'💵 Tiền mặt':'💳 Chuyển khoản' ?></strong>
        </div>
        <?php if($o['payment_method']==='transfer' && !empty($o['transfer_reference'])): ?>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Mã GD</span>
          <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;font-size:.8rem"><?= htmlspecialchars($o['transfer_reference']) ?></code>
        </div>
        <?php endif; ?>
        <?php if(!empty($o['driver_note'])): ?>
        <div class="mb-2">
          <span class="text-muted" style="font-size:.78rem">Ghi chú đã gửi:</span>
          <div style="font-size:.82rem;color:#374151;background:#fff;padding:6px 10px;border-radius:6px;border:1px solid #e5e7eb;margin-top:2px"><?= htmlspecialchars($o['driver_note']) ?></div>
        </div>
        <?php endif; ?>
        <?php if(!empty($o['reported_at'])): ?>
        <div style="font-size:.72rem;color:#9ca3af">Đã báo cáo lúc <?= date('d/m/Y H:i', strtotime($o['reported_at'])) ?></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="card-custom">
      <div class="section-title">Hóa đơn</div>
      <div class="fee-box mb-3">
        <div style="font-size:.78rem;color:#9ca3af">Tổng phí vận chuyển</div>
        <div style="font-size:1.4rem;font-weight:700;color:var(--orange)"><?= number_format($o['total_amount']) ?>đ</div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:.85rem">
        <span class="text-muted">Trạng thái</span>
        <?php
          $status_meta = [
            'unpaid'           => ['#6b7280', '#F3F4F6', 'bi-clock',           'Chưa thanh toán'],
            'cash_collected'   => ['#92400E', '#FEF3C7', 'bi-hourglass-split', 'Đã thu — chờ nộp két'],
            'transfer_pending' => ['#1E40AF', '#DBEAFE', 'bi-hourglass-split', 'Chờ đối chiếu CK'],
            'paid'             => ['#15803D', '#DCFCE7', 'bi-check-circle',    'Đã thanh toán'],
            'rejected'         => ['#991B1B', '#FEE2E2', 'bi-x-circle',        'Bị từ chối'],
          ];
          [$col, $bg, $ic, $lbl] = $status_meta[$ps] ?? $status_meta['unpaid'];
        ?>
        <span style="background:<?= $bg ?>;color:<?= $col ?>;padding:3px 10px;border-radius:20px;font-size:.78rem;font-weight:600">
          <i class="bi <?= $ic ?> me-1"></i><?= $lbl ?>
        </span>
      </div>

      <?php if($o['payment_method']): ?>
      <div class="d-flex justify-content-between" style="font-size:.85rem">
        <span class="text-muted">Hình thức</span>
        <span class="fw-bold"><?= $o['payment_method']==='cash'?'💵 Tiền mặt':'💳 Chuyển khoản' ?></span>
      </div>
      <?php endif; ?>

      <?php if($ps==='paid' && !empty($o['confirmed_at'])): ?>
      <div class="d-flex justify-content-between" style="font-size:.78rem;color:#9ca3af;margin-top:4px">
        <span>Xác nhận lúc</span>
        <span><?= date('d/m/Y H:i', strtotime($o['confirmed_at'])) ?></span>
      </div>
      <?php endif; ?>

      <div class="mt-3" style="font-size:.75rem;color:#9ca3af">
        <i class="bi bi-info-circle me-1"></i>Chỉ kế toán mới có quyền xác nhận đã nhận tiền (đối chiếu sao kê / nộp két).
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="confirm-overlay" id="confirm-overlay">
  <div class="confirm-box">
    <div class="confirm-icon" id="confirm-icon"></div>
    <h5 id="confirm-title"></h5>
    <p id="confirm-desc"></p>
    <div class="confirm-btns">
      <button type="button" class="btn-cancel-modal" onclick="closeConfirm()">Hủy</button>
      <button type="button" class="btn-confirm-modal" id="confirm-ok-btn" onclick="submitConfirm()">Xác nhận</button>
    </div>
  </div>
</div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if($action==='order_detail' && $order_detail): ?>
window.addEventListener('load', function () {
  var mapEl = document.getElementById('detail-map');
  if (!mapEl) return;

  var pickupLat = <?= json_encode((float)$order_detail['pickup_lat']) ?>;
  var pickupLng = <?= json_encode((float)$order_detail['pickup_lng']) ?>;
  var deliveryLat = <?= json_encode((float)$order_detail['delivery_lat']) ?>;
  var deliveryLng = <?= json_encode((float)$order_detail['delivery_lng']) ?>;

  if (
    isNaN(pickupLat) || isNaN(pickupLng) ||
    isNaN(deliveryLat) || isNaN(deliveryLng)
  ) {
    console.error('Toạ độ không hợp lệ');
    return;
  }

  var map = L.map('detail-map').setView([pickupLat, pickupLng], 12);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  var pickupIcon = L.divIcon({
    html:'<div style="background:#16A34A;width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',
    iconSize:[16,16],
    iconAnchor:[8,8]
  });

  var deliveryIcon = L.divIcon({
    html:'<div style="background:#DC2626;width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',
    iconSize:[16,16],
    iconAnchor:[8,8]
  });

  L.marker([pickupLat, pickupLng], {icon: pickupIcon})
    .addTo(map)
    .bindPopup('<strong>Điểm nhận hàng</strong>');

  L.marker([deliveryLat, deliveryLng], {icon: deliveryIcon})
    .addTo(map)
    .bindPopup('<strong>Điểm giao hàng</strong>');

  setTimeout(function() {
    map.invalidateSize();
  }, 200);

  fetchOsrmRoute(map, pickupLat, pickupLng, deliveryLat, deliveryLng, null);
});
<?php endif; ?>

var _confirmForm = null;
var _confirmConfig = {
  picked_up:  {icon:'📦', bg:'#EDE9FE', title:'Xác nhận đã nhận hàng?', desc:'Bạn xác nhận đã lấy hàng từ điểm nhận và sẵn sàng vận chuyển.', color:'#7C3AED'},
  in_transit: {icon:'🚛', bg:'#FFF7ED', title:'Bắt đầu vận chuyển?', desc:'Xác nhận đang trên đường giao hàng đến điểm đến.', color:'#F97316'},
  delivered:  {icon:'✅', bg:'#DCFCE7', title:'Giao hàng thành công?', desc:'Xác nhận khách hàng đã nhận được hàng.', color:'#16A34A'},
  failed:     {icon:'❌', bg:'#FEE2E2', title:'Giao hàng thất bại?', desc:'Xác nhận không thể giao hàng trong lần này.', color:'#DC2626'}
};

function showConfirm(form, status) {
  _confirmForm = form;
  var cfg = _confirmConfig[status] || {
    icon:'❓',
    bg:'#F1F5F9',
    title:'Xác nhận?',
    desc:'',
    color:'#1A3C5E'
  };

  document.getElementById('confirm-icon').textContent = cfg.icon;
  document.getElementById('confirm-icon').style.background = cfg.bg;
  document.getElementById('confirm-title').textContent = cfg.title;
  document.getElementById('confirm-desc').textContent = cfg.desc;
  document.getElementById('confirm-ok-btn').style.background = cfg.color;
  document.getElementById('confirm-overlay').classList.add('show');
}

function closeConfirm() {
  document.getElementById('confirm-overlay').classList.remove('show');
  _confirmForm = null;
}

function submitConfirm() {
  if (_confirmForm) {
    _confirmForm.submit();
  }
}

function selectPay(oid, type) {
  var cash = document.getElementById('lbl-cash-' + oid);
  var transfer = document.getElementById('lbl-transfer-' + oid);
  var refRow = document.getElementById('ref-row-' + oid);

  if (!cash || !transfer) return;

  cash.style.borderColor = type === 'cash' ? 'var(--orange)' : '#e5e7eb';
  transfer.style.borderColor = type === 'transfer' ? 'var(--orange)' : '#e5e7eb';
  cash.style.background = type === 'cash' ? '#FFF7ED' : '#fff';
  transfer.style.background = type === 'transfer' ? '#FFF7ED' : '#fff';

  if (refRow) refRow.style.display = (type === 'transfer') ? '' : 'none';
}

function validatePay(oid) {
  var form = document.getElementById('pay-form-' + oid);
  if (!form) return true;
  var method = form.querySelector('input[name="payment_method"]:checked');
  if (!method) {
    alert('Vui lòng chọn hình thức thanh toán (Tiền mặt hoặc Chuyển khoản)');
    return false;
  }
  if (method.value === 'transfer') {
    var ref = form.querySelector('input[name="transfer_reference"]');
    if (!ref || ref.value.trim() === '') {
      alert('Vui lòng nhập Mã giao dịch / Nội dung chuyển khoản để kế toán đối chiếu sao kê.');
      if (ref) ref.focus();
      return false;
    }
  }
  return true;
}

var overlay = document.getElementById('confirm-overlay');
if (overlay) {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) {
      closeConfirm();
    }
  });
}

<?php if($order_detail && !empty($order_detail['payment_method'])): ?>
selectPay(<?= (int)$order_detail['id'] ?>, '<?= $order_detail['payment_method'] ?>');
<?php endif; ?>

function fetchOsrmRoute(mapObj, lat1, lng1, lat2, lng2, callback) {
  if (mapObj._lrmControl) {
    mapObj.removeControl(mapObj._lrmControl);
    mapObj._lrmControl = null;
  }
  var control = L.Routing.control({
    waypoints: [L.latLng(lat1, lng1), L.latLng(lat2, lng2)],
    router: L.Routing.osrmv1({
      serviceUrl: 'https://router.project-osrm.org/route/v1',
      profile: 'driving'
    }),
    lineOptions: {
      styles: [{color:'#F97316', weight:4, opacity:0.85}],
      extendToWaypoints: true,
      missingRouteTolerance: 0
    },
    show: false,
    addWaypoints: false,
    draggableWaypoints: false,
    fitSelectedRoutes: false,
    createMarker: function(){ return null; }
  }).addTo(mapObj);
  mapObj._lrmControl = control;
  control.on('routesfound', function(e){
    var route = e.routes[0];
    var distKm = route.summary.totalDistance / 1000;
    var timeSec = route.summary.totalTime;
    var bounds = L.latLngBounds(route.coordinates);
    mapObj.fitBounds(bounds, {padding:[30,30]});
    if (callback) callback(null, distKm, timeSec);
  });
  control.on('routingerror', function(){
    var layer = L.polyline([[lat1,lng1],[lat2,lng2]],{color:'#F97316',weight:3,dashArray:'8 6'}).addTo(mapObj);
    mapObj.fitBounds(layer.getBounds(),{padding:[30,30]});
    if (callback) callback(layer, 0, 0);
  });
}
</script>

<?php if(!empty($route_suggestion) && $action === 'dashboard'): ?>
<script>
<?php
$route_pts = json_encode(array_map(fn($r) => [
    'lat'   => (float)$r['delivery_lat'],
    'lng'   => (float)$r['delivery_lng'],
    'label' => '#'.$r['id'].' '.$r['cargo_name'],
    'fee'   => $r['total_amount'],
], $route_suggestion));
$start_pt = json_encode($route_start);
?>
window.addEventListener('load', async function(){
  var rmapEl = document.getElementById('route-map');
  if(!rmapEl) return;

  var rmap = L.map('route-map').setView([21.028, 105.834], 11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(rmap);

  var pts   = <?= $route_pts ?>;
  var start = <?= $start_pt ?>;
  var coords = [];

  // Thêm điểm xuất phát S
  if(start && start.lat && start.lng){
    coords.push([start.lat, start.lng]);
    var sIcon = L.divIcon({
      html: "<div style='background:#1A3C5E;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)'>S</div>",
      iconSize:[28,28], iconAnchor:[14,14]
    });
    L.marker([start.lat, start.lng],{icon:sIcon}).addTo(rmap).bindPopup('<strong>Vị trí của bạn</strong>');
  }

  // Thêm điểm giao theo thứ tự
  pts.forEach(function(p, i){
    coords.push([p.lat, p.lng]);
    var ic = L.divIcon({
      html: "<div style='background:#F97316;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)'>"+(i+1)+"</div>",
      iconSize:[28,28], iconAnchor:[14,14]
    });
    L.marker([p.lat,p.lng],{icon:ic}).addTo(rmap)
      .bindPopup('<strong>'+p.label+'</strong><br>'+Number(p.fee).toLocaleString('vi-VN')+'đ');
  });

  // Vẽ tuyến đường thực tế qua OSRM
  if(coords.length > 1){
    var coordStr = coords.map(function(c){ return c[1]+','+c[0]; }).join(';');
    var url = 'https://router.project-osrm.org/route/v1/driving/'+coordStr+'?overview=full&geometries=geojson';
    try {
      var res  = await fetch(url);
      var data = await res.json();
      if(data.code === 'Ok' && data.routes.length > 0){
        var latlngs = data.routes[0].geometry.coordinates.map(function(c){ return [c[1],c[0]]; });
        var poly = L.polyline(latlngs,{color:'#F97316',weight:4,opacity:.85}).addTo(rmap);
        rmap.fitBounds(poly.getBounds(),{padding:[30,30]});
      } else {
        var poly = L.polyline(coords,{color:'#F97316',weight:3,dashArray:'8 6'}).addTo(rmap);
        rmap.fitBounds(poly.getBounds(),{padding:[30,30]});
      }
    } catch(e){
      var poly = L.polyline(coords,{color:'#F97316',weight:3,dashArray:'8 6'}).addTo(rmap);
      rmap.fitBounds(poly.getBounds(),{padding:[30,30]});
    }
  } else if(coords.length === 1){
    rmap.setView(coords[0], 13);
  }

  setTimeout(function() {
    rmap.invalidateSize();
  }, 200);
});
</script>
<?php endif; ?>

<script>
// ── GPS TRACKING ─────────────────────────────────────────────
var _gpsInterval = null;
var _gpsMarker   = null;

function updateGpsStatus(ok, text) {
  var dot  = document.getElementById('gps-dot');
  var span = document.getElementById('gps-text');
  if (!dot || !span) return;
  dot.style.background = ok ? '#22c55e' : '#ef4444';
  span.textContent = text;
}

function sendGps(lat, lng, accuracy) {
  fetch('index.php?page=driver_update_gps', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({lat: lat, lng: lng, accuracy: accuracy})
  })
  .then(function(r){ return r.json(); })
  .then(function(data){
    if (data.ok) {
      updateGpsStatus(true, 'GPS: ' + lat.toFixed(5) + ', ' + lng.toFixed(5));
    } else {
      updateGpsStatus(false, 'Lỗi gửi GPS');
    }
  })
  .catch(function(){
    updateGpsStatus(false, 'Mất kết nối');
  });
}

function startGpsTracking() {
  if (!navigator.geolocation) {
    updateGpsStatus(false, 'Thiết bị không hỗ trợ GPS');
    return;
  }

  // Lấy vị trí ngay lập tức
  navigator.geolocation.getCurrentPosition(
    function(pos) {
      sendGps(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
    },
    function(err) {
      updateGpsStatus(false, 'Không thể lấy vị trí');
    },
    {enableHighAccuracy: true, timeout: 10000}
  );

  // Theo dõi liên tục mỗi 15 giây
  if (_gpsInterval) clearInterval(_gpsInterval);
  _gpsInterval = setInterval(function() {
    navigator.geolocation.getCurrentPosition(
      function(pos) {
        sendGps(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
      },
      function(err) {
        updateGpsStatus(false, 'Không thể cập nhật vị trí');
      },
      {enableHighAccuracy: true, timeout: 10000}
    );
  }, 15000);
}

// Bắt đầu tracking khi trang load
document.addEventListener('DOMContentLoaded', function() {
  startGpsTracking();
});
</script>
</body>
</html>