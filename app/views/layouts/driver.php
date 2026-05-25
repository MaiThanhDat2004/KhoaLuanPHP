<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? 'Tài xế' ?> – <?= APP_NAME ?></title>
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
    <div><span><?= APP_NAME ?></span><small>Tài xế</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=driver_dashboard" class="<?= ($active_menu??'')==='dashboard'?'active':'' ?>"><i class="bi bi-grid-1x2"></i> Tổng quan</a>
    <a href="index.php?page=driver_dashboard&action=orders" class="<?= ($active_menu??'')==='orders'?'active':'' ?>"><i class="bi bi-list-ul"></i> Đơn được phân công</a>
    <a href="index.php?page=driver_dashboard&action=orders&status=assigned" class="<?= ($active_menu??'')==='assigned'?'active':'' ?>">
      <i class="bi bi-hourglass-split"></i> Chờ nhận hàng
      <?php if(($stats['assigned']??0)>0): ?><span style="background:var(--orange);color:#fff;border-radius:10px;padding:1px 7px;font-size:.7rem;margin-left:auto"><?= $stats['assigned'] ?></span><?php endif; ?>
    </a>
    <a href="index.php?page=driver_dashboard&action=orders&status=in_transit" class="<?= ($active_menu??'')==='in_transit'?'active':'' ?>"><i class="bi bi-truck"></i> Đang vận chuyển</a>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var _confirmForm=null;
var _confirmConfig={
  picked_up: {icon:'📦',bg:'#EDE9FE',title:'Xác nhận đã nhận hàng?',desc:'Bạn xác nhận đã lấy hàng từ điểm nhận và sẵn sàng vận chuyển.',color:'#7C3AED'},
  in_transit:{icon:'🚛',bg:'#FFF7ED',title:'Bắt đầu vận chuyển?',desc:'Xác nhận đang trên đường giao hàng đến điểm đến.',color:'#F97316'},
  delivered: {icon:'✅',bg:'#DCFCE7',title:'Giao hàng thành công?',desc:'Xác nhận khách hàng đã nhận được hàng.',color:'#16A34A'},
  failed:    {icon:'❌',bg:'#FEE2E2',title:'Giao hàng thất bại?',desc:'Xác nhận không thể giao hàng trong lần này.',color:'#DC2626'},
};
function showConfirm(form,status){
  _confirmForm=form;
  var cfg=_confirmConfig[status]||{icon:'❓',bg:'#F1F5F9',title:'Xác nhận?',desc:'',color:'var(--navy)'};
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
function selectPay(type){
  document.getElementById('lbl-cash').style.borderColor=type==='cash'?'var(--orange)':'#e5e7eb';
  document.getElementById('lbl-transfer').style.borderColor=type==='transfer'?'var(--orange)':'#e5e7eb';
  document.getElementById('lbl-cash').style.background=type==='cash'?'#FFF7ED':'#fff';
  document.getElementById('lbl-transfer').style.background=type==='transfer'?'#FFF7ED':'#fff';
}
</script>
<?= $extra_js ?? '' ?>
</body>
</html>