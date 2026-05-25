<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? 'Khách hàng' ?> – <?= APP_NAME ?></title>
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
    .sidebar-brand span{color:#fff;font-weight:700;font-size:.95rem;line-height:1.3;}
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
    .section-title{font-size:.75rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.07em;margin:18px 0 12px;display:flex;align-items:center;gap:8px;}
    .section-title::after{content:'';flex:1;height:1px;background:#f0f0f0;}
    .badge-status{padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .s-pending{background:#FEF3C7;color:#92400E;}
    .s-approved{background:#DBEAFE;color:#1E40AF;}
    .s-rejected{background:#FEE2E2;color:#991B1B;}
    .s-assigned{background:#EDE9FE;color:#5B21B6;}
    .s-picked_up,.s-in_transit{background:#FFF7ED;color:#C2410C;}
    .s-delivered{background:#DCFCE7;color:#15803D;}
    .s-failed{background:#FEE2E2;color:#991B1B;}
    .pay-paid{background:#DCFCE7;color:#15803D;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .pay-unpaid{background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:600;}
    .alert{border-radius:10px;font-size:.87rem;padding:10px 14px;}
    .fee-box{background:linear-gradient(135deg,#FFF7ED,#FFFBF5);border:1.5px solid #FED7AA;border-radius:12px;padding:16px 20px;}
    .fee-box .fee-main{font-size:1.5rem;font-weight:700;color:var(--orange);}
    .fee-box .fee-detail{font-size:.8rem;color:#9ca3af;margin-top:2px;}
    #map{height:280px;border-radius:12px;border:1.5px solid #e5e7eb;z-index:1;}
    #detail-map{height:220px;border-radius:12px;border:1.5px solid #e5e7eb;z-index:1;}
    .autocomplete-list{position:absolute;z-index:9999;background:#fff;border:1.5px solid #e5e7eb;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.1);max-height:200px;overflow-y:auto;width:100%;}
    .autocomplete-list div{padding:10px 14px;cursor:pointer;font-size:.88rem;border-bottom:1px solid #f5f5f5;}
    .autocomplete-list div:hover{background:#FFF7ED;color:var(--orange);}
    .autocomplete-list div:last-child{border-bottom:none;}
    .input-wrap{position:relative;}
    .table thead th{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;border-bottom:2px solid #f0f0f0;padding:9px 12px;}
    .table tbody td{padding:11px 12px;font-size:.88rem;vertical-align:middle;border-bottom:1px solid #f9f9f9;}
    .table tbody tr:hover{background:#fafafa;}
    <?= $extra_css ?? '' ?>
  </style>
  <?= $extra_head ?? '' ?>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Khách hàng</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=customer_dashboard" class="<?= ($active_menu??'')==='dashboard'?'active':'' ?>"><i class="bi bi-grid-1x2"></i> Tổng quan</a>
    <a href="index.php?page=customer_dashboard&action=create_order" class="<?= ($active_menu??'')==='create_order'?'active':'' ?>"><i class="bi bi-plus-circle"></i> Tạo đơn vận chuyển</a>
    <a href="index.php?page=customer_dashboard&action=orders" class="<?= ($active_menu??'')==='orders'?'active':'' ?>"><i class="bi bi-list-ul"></i> Đơn hàng của tôi</a>
    <a href="index.php?page=customer_dashboard&action=profile" class="<?= ($active_menu??'')==='profile'?'active':'' ?>"><i class="bi bi-person"></i> Thông tin cá nhân</a>
  </div>
  <div class="sidebar-footer">
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>
<div class="main">
  <?= $content ?? '' ?>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $extra_js ?? '' ?>
</body>
</html>