<?php
// Cách dùng trong view:
// $page_title = 'Tên trang';
// $active_menu = 'admin_dashboard'; // key menu đang active
// ob_start();
// ... nội dung trang ...
// $content = ob_get_clean();
// include 'app/views/layouts/admin.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? 'Admin' ?> – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--navy:#1A3C5E;--navy-dark:#0F2942;--orange:#F97316;--orange-hover:#EA6A0A;--bg:#F1F5F9;}
    body{background:var(--bg);font-family:'Segoe UI',sans-serif;}
    /* Sidebar */
    .sidebar{width:260px;min-height:100vh;position:fixed;top:0;left:0;background:linear-gradient(180deg,var(--navy-dark),var(--navy));display:flex;flex-direction:column;z-index:100;}
    .sidebar-brand{padding:24px 20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid rgba(255,255,255,.08);}
    .sidebar-brand .icon{width:40px;height:40px;background:var(--orange);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;flex-shrink:0;}
    .sidebar-brand span{color:#fff;font-weight:700;font-size:1rem;}
    .sidebar-brand small{color:rgba(255,255,255,.5);font-size:.75rem;display:block;}
    .sidebar-menu{padding:16px 0;flex:1;}
    .menu-label{color:rgba(255,255,255,.35);font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:12px 20px 6px;}
    .sidebar-menu a{display:flex;align-items:center;gap:12px;padding:11px 20px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;border-left:3px solid transparent;transition:all .2s;}
    .sidebar-menu a:hover,.sidebar-menu a.active{background:rgba(255,255,255,.08);color:#fff;border-left-color:var(--orange);}
    .sidebar-menu a i{font-size:1.1rem;width:20px;text-align:center;}
    .sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);}
    .sidebar-footer a{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.6);text-decoration:none;font-size:.88rem;}
    .sidebar-footer a:hover{color:#fff;}
    /* Main */
    .main{margin-left:260px;padding:32px;}
    /* Common components */
    .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
    .page-header h4{font-size:1.3rem;font-weight:700;color:var(--navy);margin:0;}
    .page-header p{font-size:.85rem;color:#6b7280;margin:3px 0 0;}
    .card-custom{background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.06);padding:24px;}
    .stat-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;align-items:center;gap:14px;transition:transform .2s;}
    .stat-card:hover{transform:translateY(-3px);}
    .stat-icon{width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;}
    .stat-card h3{font-size:1.8rem;font-weight:700;margin:0;color:var(--navy);}
    .stat-card p{margin:0;font-size:.85rem;color:#6b7280;}
    /* Buttons */
    .btn-primary-custom{background:var(--orange);border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .2s;cursor:pointer;}
    .btn-primary-custom:hover{background:var(--orange-hover);color:#fff;}
    .btn-secondary-custom{background:var(--navy);border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .2s;cursor:pointer;}
    .btn-secondary-custom:hover{background:var(--navy-dark);color:#fff;}
    /* Forms */
    .form-label{font-size:.85rem;font-weight:600;color:#374151;margin-bottom:6px;}
    .form-control,.form-select{border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 14px;font-size:.9rem;transition:border-color .2s,box-shadow .2s;}
    .form-control:focus,.form-select:focus{border-color:var(--navy);box-shadow:0 0 0 3px rgba(26,60,94,.1);}
    /* Table */
    .table thead th{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;border-bottom:2px solid #f0f0f0;padding:10px 14px;}
    .table tbody td{padding:12px 14px;font-size:.9rem;vertical-align:middle;border-bottom:1px solid #f9f9f9;}
    .table tbody tr:hover{background:#fafafa;}
    /* Badges */
    .badge-role{padding:4px 10px;border-radius:20px;font-size:.75rem;font-weight:600;}
    .role-admin{background:#EFF6FF;color:#1D4ED8;}
    .role-coordinator{background:#F0FDF4;color:#15803D;}
    .role-driver{background:#FFF7ED;color:#C2410C;}
    .role-accountant{background:#FDF4FF;color:#7E22CE;}
    .role-customer{background:#F1F5F9;color:#475569;}
    .badge-status{padding:4px 10px;border-radius:20px;font-size:.75rem;font-weight:600;}
    .status-active{background:#DCFCE7;color:#15803D;}
    .status-locked{background:#FEE2E2;color:#B91C1C;}
    /* Action buttons */
    .btn-icon{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;border:none;font-size:.9rem;transition:background .2s;cursor:pointer;}
    .btn-edit{background:#EFF6FF;color:#2563EB;}
    .btn-edit:hover{background:#DBEAFE;}
    .btn-lock{background:#FEF2F2;color:#DC2626;}
    .btn-lock:hover{background:#FEE2E2;}
    .btn-unlock{background:#F0FDF4;color:#16A34A;}
    .btn-unlock:hover{background:#DCFCE7;}
    .btn-delete{background:#FEF2F2;color:#DC2626;}
    .btn-delete:hover{background:#FEE2E2;}
    /* Misc */
    .alert{border-radius:10px;font-size:.88rem;padding:10px 14px;}
    .section-title{font-size:.8rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.06em;margin:20px 0 14px;display:flex;align-items:center;gap:8px;}
    .section-title::after{content:'';flex:1;height:1px;background:#f0f0f0;}
    .price-pill{background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:.8rem;font-weight:600;}
    .weight-badge{background:#F1F5F9;color:#475569;padding:3px 10px;border-radius:20px;font-size:.78rem;}
    .plate-badge{background:var(--navy);color:#fff;padding:4px 12px;border-radius:8px;font-size:.85rem;font-weight:700;letter-spacing:.05em;font-family:monospace;}
    .action-btn{display:flex;align-items:center;gap:10px;padding:11px 16px;border-radius:10px;text-decoration:none;font-size:.88rem;font-weight:600;color:var(--navy);background:var(--bg);transition:background .2s;margin-bottom:8px;}
    .action-btn:hover{background:#e2e8f0;color:var(--navy);}
    .action-btn i{font-size:1rem;color:var(--orange);}
    /* Confirm modal */
    .modal-custom{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;}
    .modal-custom.show{display:flex;}
    .modal-box{background:#fff;border-radius:16px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.2);}
    .modal-box h5{font-size:1.1rem;font-weight:700;color:var(--navy);margin-bottom:16px;}
    <?= $extra_css ?? '' ?>
  </style>
  <?= $extra_head ?? '' ?>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Quản trị viên</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Tổng quan</div>
    <a href="index.php?page=admin_dashboard" class="<?= ($active_menu??'')==='admin_dashboard'?'active':'' ?>">
      <i class="bi bi-grid-1x2"></i> Dashboard
    </a>
    <div class="menu-label">Quản lý</div>
    <a href="index.php?page=admin_users" class="<?= ($active_menu??'')==='admin_users'?'active':'' ?>">
      <i class="bi bi-people"></i> Tài khoản người dùng
    </a>
    <a href="index.php?page=admin_vehicles" class="<?= ($active_menu??'')==='admin_vehicles'?'active':'' ?>">
      <i class="bi bi-truck"></i> Phương tiện
    </a>
    <a href="index.php?page=admin_vehicle_types" class="<?= ($active_menu??'')==='admin_vehicle_types'?'active':'' ?>">
      <i class="bi bi-list-ul"></i> Loại phương tiện
    </a>
    <a href="index.php?page=admin_pricing" class="<?= ($active_menu??'')==='admin_pricing'?'active':'' ?>">
      <i class="bi bi-currency-dollar"></i> Bảng giá
    </a>
    <div class="menu-label">Hệ thống</div>
    <a href="index.php?page=admin_settings" class="<?= ($active_menu??'')==='admin_settings'?'active':'' ?>">
      <i class="bi bi-gear"></i> Cấu hình hệ thống
    </a>
    <a href="index.php?page=admin_backup" class="<?= ($active_menu??'')==='admin_backup'?'active':'' ?>">
      <i class="bi bi-cloud-download"></i> Sao lưu dữ liệu
    </a>
  </div>
  <div class="sidebar-footer">
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>

<!-- Main -->
<div class="main">
  <?= $content ?? '' ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $extra_js ?? '' ?>
</body>
</html>