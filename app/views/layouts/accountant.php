<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? 'Kế toán' ?> – <?= APP_NAME ?></title>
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
    <?= $extra_css ?? '' ?>
  </style>
  <?= $extra_head ?? '' ?>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Kế toán</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=accountant_dashboard" class="<?= ($active_menu??'')==='dashboard'?'active':'' ?>"><i class="bi bi-grid-1x2"></i> Tổng quan</a>
    <a href="index.php?page=accountant_dashboard&action=invoices" class="<?= ($active_menu??'')==='invoices'?'active':'' ?>">
      <i class="bi bi-receipt"></i> Danh sách hóa đơn
      <?php if(($stats['unpaid']??0)>0): ?><span style="background:var(--orange);color:#fff;border-radius:10px;padding:1px 7px;font-size:.7rem;margin-left:auto"><?= $stats['unpaid'] ?></span><?php endif; ?>
    </a>
    <a href="index.php?page=accountant_dashboard&action=invoices&status=unpaid" class="<?= ($active_menu??'')==='unpaid'?'active':'' ?>"><i class="bi bi-clock-history"></i> Chờ xác nhận</a>
    <a href="index.php?page=accountant_dashboard&action=report" class="<?= ($active_menu??'')==='report'?'active':'' ?>"><i class="bi bi-bar-chart"></i> Báo cáo doanh thu</a>
  </div>
  <div class="sidebar-footer">
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>
<div class="main">
  <?= $content ?? '' ?>
</div>
<!-- Confirm Modal -->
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var _confirmForm=null;
function showConfirm(form,type){
  _confirmForm=form;
  var configs={
    confirm:{icon:'💰',bg:'#DCFCE7',title:'Xác nhận thanh toán?',desc:'Xác nhận đã nhận được tiền từ khách hàng.',color:'#16A34A'},
    cancel: {icon:'↩️',bg:'#FEF3C7',title:'Hủy xác nhận thanh toán?',desc:'Hóa đơn sẽ chuyển về trạng thái chưa thanh toán.',color:'#D97706'},
  };
  var cfg=configs[type]||configs.confirm;
  document.getElementById('confirm-icon').textContent=cfg.icon;
  document.getElementById('confirm-icon').style.background=cfg.bg;
  document.getElementById('confirm-title').textContent=cfg.title;
  document.getElementById('confirm-desc').textContent=cfg.desc;
  document.getElementById('confirm-ok-btn').style.background=cfg.color;
  document.getElementById('confirm-overlay').classList.add('show');
}
function closeConfirm(){document.getElementById('confirm-overlay').classList.remove('show');_confirmForm=null;}
function submitConfirm(){if(_confirmForm)_confirmForm.submit();closeConfirm();}
document.getElementById('confirm-overlay').addEventListener('click',function(e){if(e.target===this)closeConfirm();});
</script>
<?= $extra_js ?? '' ?>
</body>
</html>