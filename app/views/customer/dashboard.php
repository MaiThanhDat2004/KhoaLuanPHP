<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> – Khách hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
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
    .btn-orange:disabled{background:#FDBA74;cursor:not-allowed;}
    .btn-navy{background:var(--navy);border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-navy:hover{background:var(--navy-dark);color:#fff;}
    .btn-red{background:#DC2626;border:none;color:#fff;border-radius:10px;padding:9px 20px;font-size:.9rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s;cursor:pointer;}
    .btn-red:hover{background:#B91C1C;color:#fff;}
    .form-label{font-size:.83rem;font-weight:600;color:#374151;margin-bottom:5px;}
    .form-control,.form-select{border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 13px;font-size:.9rem;transition:border-color .2s;}
    .form-control:focus,.form-select:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,.1);}
    .section-title{font-size:.75rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.07em;margin:18px 0 12px;display:flex;align-items:center;gap:8px;}
    .section-title::after{content:'';flex:1;height:1px;background:#f0f0f0;}
    #map{height:280px;border-radius:12px;border:1.5px solid #e5e7eb;z-index:1;}
    .autocomplete-list{position:absolute;z-index:9999;background:#fff;border:1.5px solid #e5e7eb;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.1);max-height:200px;overflow-y:auto;width:100%;}
    .autocomplete-list div{padding:10px 14px;cursor:pointer;font-size:.88rem;border-bottom:1px solid #f5f5f5;}
    .autocomplete-list div:hover{background:#FFF7ED;color:var(--orange);}
    .autocomplete-list div:last-child{border-bottom:none;}
    .input-wrap{position:relative;}
    .fee-box{background:linear-gradient(135deg,#FFF7ED,#FFFBF5);border:1.5px solid #FED7AA;border-radius:12px;padding:16px 20px;}
    .fee-box .fee-main{font-size:1.5rem;font-weight:700;color:var(--orange);}
    .fee-box .fee-detail{font-size:.8rem;color:#9ca3af;margin-top:2px;}
    .table thead th{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;border-bottom:2px solid #f0f0f0;padding:9px 12px;}
    .table tbody td{padding:11px 12px;font-size:.88rem;vertical-align:middle;border-bottom:1px solid #f9f9f9;}
    .table tbody tr:hover{background:#fafafa;}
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
    #detail-map{height:220px;border-radius:12px;border:1.5px solid #e5e7eb;}
  </style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="icon"><i class="bi bi-truck-front-fill"></i></div>
    <div><span><?= APP_NAME ?></span><small>Khách hàng</small></div>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu</div>
    <a href="index.php?page=customer_dashboard" class="<?= $action==='dashboard'?'active':'' ?>">
      <i class="bi bi-grid-1x2"></i> Tổng quan
    </a>
    <a href="index.php?page=customer_dashboard&action=create_order" class="<?= $action==='create_order'?'active':'' ?>">
      <i class="bi bi-plus-circle"></i> Tạo đơn vận chuyển
    </a>
    <a href="index.php?page=customer_dashboard&action=orders" class="<?= $action==='orders'?'active':'' ?>">
      <i class="bi bi-list-ul"></i> Đơn hàng của tôi
    </a>
    <a href="index.php?page=customer_dashboard&action=profile" class="<?= $action==='profile'?'active':'' ?>">
      <i class="bi bi-person"></i> Thông tin cá nhân
    </a>
  </div>
  <div class="sidebar-footer">
    <a href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
  </div>
</div>

<div class="main">

<?php if ($order_success): ?>
  <div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($order_success) ?></div>
<?php endif; ?>
<?php if ($order_error): ?>
  <div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($order_error) ?></div>
<?php endif; ?>
<?php if ($profile_success): ?>
  <div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($profile_success) ?></div>
<?php endif; ?>
<?php if ($profile_error): ?>
  <div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($profile_error) ?></div>
<?php endif; ?>

<?php if ($customer['is_restricted']): ?>
  <div class="alert alert-danger mb-3">
    <i class="bi bi-slash-circle me-2"></i>
    <strong>Tài khoản bị hạn chế:</strong> <?= htmlspecialchars($customer['restrict_reason']) ?>. Vui lòng liên hệ điều phối viên.
  </div>
<?php endif; ?>

<?php if ($action === 'dashboard'): ?>
<div class="page-header">
  <h4>Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h4>
  <p>Quản lý đơn vận chuyển của bạn</p>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#EFF6FF"><i class="bi bi-box-seam" style="color:#3B82F6"></i></div>
      <div><h3><?= $stats['total'] ?></h3><p>Tổng đơn hàng</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FEF3C7"><i class="bi bi-hourglass-split" style="color:#D97706"></i></div>
      <div><h3><?= $stats['pending'] ?></h3><p>Chờ duyệt</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#FFF7ED"><i class="bi bi-truck" style="color:var(--orange)"></i></div>
      <div><h3><?= $stats['transit'] ?></h3><p>Đang vận chuyển</p></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#DCFCE7"><i class="bi bi-check-circle" style="color:#16A34A"></i></div>
      <div><h3><?= $stats['delivered'] ?></h3><p>Đã giao thành công</p></div>
    </div>
  </div>
</div>
<div class="d-flex gap-3 mb-4">
  <a href="index.php?page=customer_dashboard&action=create_order" class="btn-orange">
    <i class="bi bi-plus-lg"></i> Tạo đơn mới
  </a>
  <a href="index.php?page=customer_dashboard&action=orders" class="btn-navy">
    <i class="bi bi-list-ul"></i> Xem tất cả đơn
  </a>
</div>
<?php if (!empty($orders)): ?>
<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <strong style="color:var(--navy)">Đơn hàng gần nhất</strong>
    <a href="index.php?page=customer_dashboard&action=orders" style="font-size:.85rem;color:var(--orange);text-decoration:none">Xem tất cả →</a>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Hàng hóa</th><th>Điểm giao</th><th>Trạng thái</th><th>Phí</th></tr></thead>
      <tbody>
      <?php foreach (array_slice($orders,0,5) as $o):
        $sl=['pending'=>['Chờ duyệt','s-pending'],'approved'=>['Đã duyệt','s-approved'],'rejected'=>['Từ chối','s-rejected'],'assigned'=>['Đã phân công','s-assigned'],'picked_up'=>['Đã nhận hàng','s-picked_up'],'in_transit'=>['Đang vận chuyển','s-in_transit'],'delivered'=>['Đã giao','s-delivered'],'failed'=>['Thất bại','s-failed']];
        [$lb,$cls]=$sl[$o['status']]??[$o['status'],''];
      ?>
      <tr>
        <td><a href="index.php?page=customer_dashboard&action=order_detail&id=<?= $o['id'] ?>" style="color:var(--orange);font-weight:600;text-decoration:none">#<?= $o['id'] ?></a></td>
        <td><?= htmlspecialchars($o['cargo_name']) ?></td>
        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($o['delivery_address']) ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= $lb ?></span></td>
        <td style="color:var(--orange);font-weight:600"><?= number_format($o['total_amount']) ?>đ</td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php elseif ($action === 'create_order'): ?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div><h4>Tạo đơn vận chuyển</h4><p>Điền thông tin hàng hóa và địa điểm</p></div>
  <a href="index.php?page=customer_dashboard" class="btn-navy"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>
<form method="POST" action="index.php?page=customer_dashboard" id="order-form">
  <input type="hidden" name="act" value="create_order">
  <input type="hidden" name="pickup_lat" id="pickup_lat">
  <input type="hidden" name="pickup_lng" id="pickup_lng">
  <input type="hidden" name="delivery_lat" id="delivery_lat">
  <input type="hidden" name="delivery_lng" id="delivery_lng">
  <input type="hidden" name="distance_km" id="distance_km">
  <input type="hidden" name="estimated_fee" id="estimated_fee">

  <div class="row g-4">
    <div class="col-md-7">
      <div class="card-custom mb-3">
        <div class="section-title">Thông tin hàng hóa</div>
        <div class="mb-3">
          <label class="form-label">Tên hàng hóa <span class="text-danger">*</span></label>
          <input type="text" name="cargo_name" class="form-control" placeholder="VD: Điện thoại, Quần áo..." required>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label">Khối lượng (kg) <span class="text-danger">*</span></label>
            <input type="number" name="cargo_weight" id="cargo_weight" class="form-control" min="0.1" step="0.1" placeholder="VD: 5" required oninput="onWeightChange()">
          </div>
          <div class="col-6">
            <label class="form-label">Loại phương tiện <span class="text-danger">*</span></label>
            <select name="vehicle_type_id" id="vehicle_type_id" class="form-select" required onchange="calcFee()">
              <option value="">-- Chọn loại xe --</option>
              <?php foreach ($vehicle_types as $vt): ?>
                <option value="<?= $vt['id'] ?>" data-base="<?= $vt['base_fee'] ?>" data-pkm="<?= $vt['fee_per_km'] ?>" data-max="<?= $vt['max_weight'] ?>">
                  <?= htmlspecialchars($vt['name']) ?> (≤ <?= number_format($vt['max_weight']) ?> kg)
                </option>
              <?php endforeach; ?>
            </select>
            <div id="vehicle-suggest" style="margin-top:8px;font-size:.85rem;"></div>
          </div>
        </div>
        <div class="mb-1">
          <label class="form-label">Ghi chú hàng hóa</label>
          <textarea name="cargo_note" class="form-control" rows="2" placeholder="Hàng dễ vỡ, cần bảo quản lạnh..."></textarea>
        </div>
      </div>

      <div class="card-custom mb-3">
        <div class="section-title">Địa điểm vận chuyển</div>
        <div class="mb-3">
          <label class="form-label"><i class="bi bi-geo-alt-fill text-success me-1"></i>Điểm nhận hàng <span class="text-danger">*</span></label>
          <div class="input-wrap">
            <input type="text" id="pickup_input" name="pickup_address" class="form-control" placeholder="Nhập địa chỉ nhận hàng..." autocomplete="off" required oninput="searchAddress(this,'pickup')">
            <input type="hidden" name="pickup_name" id="pickup_name">
            <div class="autocomplete-list" id="pickup_list" style="display:none"></div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Điểm giao hàng <span class="text-danger">*</span></label>
          <div class="input-wrap">
            <input type="text" id="delivery_input" name="delivery_address" class="form-control" placeholder="Nhập địa chỉ giao hàng..." autocomplete="off" required oninput="searchAddress(this,'delivery')">
            <input type="hidden" name="delivery_name" id="delivery_name">
            <div class="autocomplete-list" id="delivery_list" style="display:none"></div>
          </div>
        </div>
        <div id="map"></div>
        <div class="mt-2" style="font-size:.78rem;color:#9ca3af"><i class="bi bi-info-circle me-1"></i>Bản đồ cập nhật sau khi chọn địa chỉ từ gợi ý</div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card-custom mb-3">
        <div class="section-title">Ước tính chi phí</div>
        <div class="fee-box mb-3">
          <div style="font-size:.82rem;color:#9ca3af;margin-bottom:8px">Chọn loại xe và nhập địa chỉ để tính phí</div>
          <div class="fee-main" id="fee-display">—</div>
          <div class="fee-detail" id="fee-detail"></div>
        </div>
        <div class="mb-2" style="font-size:.83rem;color:#6b7280">
          <div class="d-flex justify-content-between mb-1"><span>Quãng đường ước tính</span><strong id="dist-display">—</strong></div>
          <div class="d-flex justify-content-between mb-1"><span>Phí cơ bản</span><strong id="base-display">—</strong></div>
          <div class="d-flex justify-content-between"><span>Phí theo km</span><strong id="pkm-display">—</strong></div>
        </div>
        <hr style="border-color:#f0f0f0">
        <div style="font-size:.78rem;color:#9ca3af"><i class="bi bi-info-circle me-1"></i>Phí thực tế có thể thay đổi tùy tình trạng giao thông</div>
      </div>

      <button type="submit" id="btn-submit-order" class="btn-orange w-100" style="justify-content:center;padding:12px" disabled>
        <i class="bi bi-hourglass-split"></i> Đang tính quãng đường...
      </button>
      <div id="route-hint" style="font-size:.75rem;color:#9ca3af;text-align:center;margin-top:6px">
        <i class="bi bi-info-circle me-1"></i>Vui lòng chọn cả điểm nhận và điểm giao để kích hoạt nút gửi
      </div>
    </div>
  </div>
</form>

<?php elseif ($action === 'orders'): ?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div><h4>Đơn hàng của tôi</h4><p>Theo dõi tất cả đơn vận chuyển</p></div>
  <a href="index.php?page=customer_dashboard&action=create_order" class="btn-orange"><i class="bi bi-plus-lg"></i> Tạo đơn mới</a>
</div>
<div class="card-custom">
  <?php if (empty($orders)): ?>
    <div class="text-center py-5">
      <i class="bi bi-inbox" style="font-size:3rem;color:#d1d5db"></i>
      <p class="mt-3 text-muted">Bạn chưa có đơn hàng nào</p>
      <a href="index.php?page=customer_dashboard&action=create_order" class="btn-orange mt-2">Tạo đơn ngay</a>
    </div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Mã đơn</th><th>Hàng hóa</th><th>Điểm nhận</th><th>Điểm giao</th><th>Loại xe</th><th>Trạng thái</th><th>Phí</th><th>Thanh toán</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o):
        $sl=['pending'=>['Chờ duyệt','s-pending'],'approved'=>['Đã duyệt','s-approved'],'rejected'=>['Từ chối','s-rejected'],'assigned'=>['Đã phân công','s-assigned'],'picked_up'=>['Đã nhận hàng','s-picked_up'],'in_transit'=>['Đang vận chuyển','s-in_transit'],'delivered'=>['Đã giao','s-delivered'],'failed'=>['Thất bại','s-failed']];
        [$lb,$cls]=$sl[$o['status']]??[$o['status'],''];
      ?>
      <tr>
        <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong><div style="font-size:.75rem;color:#9ca3af"><?= date('d/m/Y',strtotime($o['created_at'])) ?></div></td>
        <td><?= htmlspecialchars($o['cargo_name']) ?><div style="font-size:.75rem;color:#9ca3af"><?= $o['cargo_weight'] ?> kg</div></td>
        <td style="max-width:130px;font-size:.82rem"><?= htmlspecialchars(substr($o['pickup_address'],0,45)) ?>...</td>
        <td style="max-width:130px;font-size:.82rem"><?= htmlspecialchars(substr($o['delivery_address'],0,45)) ?>...</td>
        <td style="font-size:.82rem"><?= htmlspecialchars($o['vehicle_type_name']) ?></td>
        <td><span class="badge-status <?= $cls ?>"><?= $lb ?></span></td>
        <td style="color:var(--orange);font-weight:600;white-space:nowrap"><?= number_format($o['total_amount']) ?>đ</td>
        <td><?php if($o['payment_status']==='paid'): ?><span class="pay-paid">Đã TT</span><?php else: ?><span class="pay-unpaid">Chưa TT</span><?php endif; ?></td>
        <td class="d-flex gap-1">
          <a href="index.php?page=customer_dashboard&action=order_detail&id=<?= $o['id'] ?>" class="btn-orange" style="padding:5px 12px;font-size:.8rem">Chi tiết</a>
          <?php if($o['status']==='pending'): ?>
          <form method="POST" action="index.php?page=customer_dashboard" onsubmit="return confirm('Bạn có chắc muốn hủy đơn #<?= $o['id'] ?>?')">
            <input type="hidden" name="act" value="cancel_order">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <button type="submit" class="btn-red" style="padding:5px 12px;font-size:.8rem"><i class="bi bi-x"></i> Hủy</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php elseif ($action === 'order_detail' && $order_detail):
  $o=$order_detail;
  $sl=['pending'=>['Chờ duyệt','s-pending'],'approved'=>['Đã duyệt','s-approved'],'rejected'=>['Từ chối','s-rejected'],'assigned'=>['Đã phân công','s-assigned'],'picked_up'=>['Đã nhận hàng','s-picked_up'],'in_transit'=>['Đang vận chuyển','s-in_transit'],'delivered'=>['Đã giao','s-delivered'],'failed'=>['Thất bại','s-failed']];
  [$lb,$cls]=$sl[$o['status']]??[$o['status'],''];
?>
<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Chi tiết đơn #<?= $o['id'] ?> <span class="badge-status <?= $cls ?> ms-2"><?= $lb ?></span></h4>
    <p>Tạo lúc <?= date('d/m/Y H:i',strtotime($o['created_at'])) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?page=customer_dashboard&action=orders" class="btn-navy"><i class="bi bi-arrow-left"></i> Quay lại</a>
    <?php if($o['status']==='pending'): ?>
    <form method="POST" action="index.php?page=customer_dashboard" onsubmit="return confirm('Bạn có chắc muốn hủy đơn #<?= $o['id'] ?>?')">
      <input type="hidden" name="act" value="cancel_order">
      <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
      <button type="submit" class="btn-red"><i class="bi bi-x-circle"></i> Hủy đơn</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<div class="row g-3">
  <div class="col-md-7">
    <div class="card-custom mb-3">
      <div class="section-title">Thông tin hàng hóa</div>
      <div class="row g-2" style="font-size:.88rem">
        <div class="col-6"><span class="text-muted">Tên hàng</span><div class="fw-bold"><?= htmlspecialchars($o['cargo_name']) ?></div></div>
        <div class="col-6"><span class="text-muted">Khối lượng</span><div class="fw-bold"><?= $o['cargo_weight'] ?> kg</div></div>
        <div class="col-6"><span class="text-muted">Loại xe</span><div class="fw-bold"><?= htmlspecialchars($o['vehicle_type_name']) ?></div></div>
        <div class="col-6"><span class="text-muted">Quãng đường</span><div class="fw-bold"><?= $o['distance_km'] ? number_format($o['distance_km'],1).' km' : '—' ?></div></div>
        <?php if ($o['cargo_note']): ?>
        <div class="col-12"><span class="text-muted">Ghi chú</span><div><?= htmlspecialchars($o['cargo_note']) ?></div></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="card-custom mb-3">
      <div class="section-title">Lộ trình</div>
      <div class="mb-2" style="font-size:.88rem">
        <div class="d-flex gap-2 mb-2">
          <i class="bi bi-geo-alt-fill text-success mt-1"></i>
          <div><div class="text-muted" style="font-size:.75rem">Điểm nhận</div><div><?= htmlspecialchars($o['pickup_address']) ?></div></div>
        </div>
        <div class="d-flex gap-2">
          <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
          <div><div class="text-muted" style="font-size:.75rem">Điểm giao</div><div><?= htmlspecialchars($o['delivery_address']) ?></div></div>
        </div>
      </div>
      <div id="detail-map"></div>
    </div>
  </div>
  <div class="col-md-5">
    <?php if ($o['driver_name']): ?>
    <div class="card-custom mb-3">
      <div class="section-title">Tài xế phụ trách</div>
      <div class="d-flex align-items-center gap-3">
        <div style="width:44px;height:44px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem"><?= mb_substr($o['driver_name'],0,1) ?></div>
        <div>
          <div class="fw-bold"><?= htmlspecialchars($o['driver_name']) ?></div>
          <div style="font-size:.82rem;color:#6b7280"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($o['driver_phone']??'—') ?></div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <div class="card-custom mb-3">
      <div class="section-title">Hóa đơn</div>
      <div class="fee-box">
        <div style="font-size:.8rem;color:#9ca3af">Tổng phí vận chuyển</div>
        <div class="fee-main"><?= number_format($o['total_amount']) ?>đ</div>
      </div>
      <div class="mt-3 d-flex justify-content-between align-items-center">
        <span style="font-size:.85rem;color:#6b7280">Trạng thái thanh toán</span>
        <?php if ($o['payment_status']==='paid'): ?>
          <span class="pay-paid"><i class="bi bi-check-circle me-1"></i>Đã thanh toán</span>
        <?php else: ?>
          <span class="pay-unpaid"><i class="bi bi-clock me-1"></i>Chưa thanh toán</span>
        <?php endif; ?>
      </div>
      <?php if ($o['payment_method']): ?>
      <div class="mt-2 d-flex justify-content-between">
        <span style="font-size:.85rem;color:#6b7280">Hình thức</span>
        <span style="font-size:.85rem;font-weight:600"><?= $o['payment_method']==='cash'?'Tiền mặt':'Chuyển khoản' ?></span>
      </div>
      <?php endif; ?>
    </div>
    <?php if ($o['status']==='rejected' && $o['reject_reason']): ?>
    <div class="alert alert-danger"><strong>Lý do từ chối:</strong> <?= htmlspecialchars($o['reject_reason']) ?></div>
    <?php endif; ?>
  </div>
</div>

<?php elseif ($action === 'profile' && $profile): ?>
<div class="page-header"><h4>Thông tin cá nhân</h4><p>Cập nhật thông tin tài khoản của bạn</p></div>
<div class="row g-4">
  <div class="col-md-7">
    <form method="POST" action="index.php?page=customer_dashboard">
      <input type="hidden" name="act" value="update_profile">
      <div class="card-custom mb-3">
        <div class="section-title">Thông tin cơ bản</div>
        <div class="mb-3">
          <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
          <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($profile['full_name']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" value="<?= htmlspecialchars($profile['email']) ?>" readonly style="background:#f9fafb;cursor:not-allowed">
          <div style="font-size:.75rem;color:#9ca3af;margin-top:4px">Email không thể thay đổi</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Số điện thoại</label>
          <input type="text" name="phone" class="form-control" placeholder="09xxxxxxxx" value="<?= htmlspecialchars($profile['phone']??'') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Loại tài khoản</label>
          <select name="customer_type" id="ctype" class="form-select" onchange="toggleCompany(this.value)">
            <option value="individual" <?= $profile['customer_type']==='individual'?'selected':'' ?>>Cá nhân</option>
            <option value="business"   <?= $profile['customer_type']==='business'  ?'selected':'' ?>>Doanh nghiệp</option>
          </select>
        </div>
        <div class="mb-3" id="company-field" style="display:<?= $profile['customer_type']==='business'?'block':'none' ?>">
          <label class="form-label">Tên công ty</label>
          <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($profile['company_name']??'') ?>">
        </div>
        <div class="mb-1">
          <label class="form-label">Địa chỉ</label>
          <input type="text" name="address" class="form-control" placeholder="Địa chỉ của bạn" value="<?= htmlspecialchars($profile['address']??'') ?>">
        </div>
      </div>
      <div class="card-custom mb-3">
        <div class="section-title">Đổi mật khẩu</div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu mới <small class="text-muted fw-normal">(để trống nếu không đổi)</small></label>
          <input type="password" name="new_password" class="form-control" placeholder="Tối thiểu 6 ký tự">
        </div>
        <div class="mb-1">
          <label class="form-label">Xác nhận mật khẩu mới</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu mới">
        </div>
      </div>
      <button type="submit" class="btn-orange"><i class="bi bi-check-lg"></i> Lưu thay đổi</button>
    </form>
  </div>
  <div class="col-md-5">
    <div class="card-custom">
      <div class="section-title">Tóm tắt tài khoản</div>
      <div style="text-align:center;padding:16px 0">
        <div style="width:64px;height:64px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.6rem;font-weight:700;margin:0 auto 12px"><?= mb_substr($profile['full_name'],0,1) ?></div>
        <div style="font-size:1.1rem;font-weight:700;color:var(--navy)"><?= htmlspecialchars($profile['full_name']) ?></div>
        <div style="font-size:.85rem;color:#6b7280"><?= htmlspecialchars($profile['email']) ?></div>
        <div style="margin-top:12px;display:inline-block;background:#FFF7ED;color:var(--orange);padding:4px 14px;border-radius:20px;font-size:.8rem;font-weight:600">
          <?= $profile['customer_type']==='business'?'Doanh nghiệp':'Cá nhân' ?>
        </div>
      </div>
      <hr style="border-color:#f0f0f0">
      <div style="font-size:.87rem">
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tổng đơn hàng</span><strong><?= $stats['total'] ?></strong></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Đã giao thành công</span><strong style="color:#16A34A"><?= $stats['delivered'] ?></strong></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Đang vận chuyển</span><strong style="color:var(--orange)"><?= $stats['transit'] ?></strong></div>
      </div>
    </div>
  </div>
</div>

<?php endif; ?>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleCompany(val){
  var el = document.getElementById('company-field');
  if (el) el.style.display = val==='business'?'block':'none';
}

function fmt(n) {
  return Math.round(n).toLocaleString('vi-VN');
}

function haversineKm(lat1, lng1, lat2, lng2) {
  var R = 6371;
  var dLat = (lat2 - lat1) * Math.PI / 180;
  var dLng = (lng2 - lng1) * Math.PI / 180;
  var a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) *
    Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLng / 2) * Math.sin(dLng / 2);
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

<?php if ($action === 'create_order'): ?>
var map = L.map('map').setView([21.028,105.834],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
  attribution:'© OpenStreetMap'
}).addTo(map);

var markers = { pickup:null, delivery:null };
var routeLine = null;
var routeRequestId = 0;

var pIcon = L.divIcon({
  html:'<div style="background:#16A34A;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',
  iconSize:[14,14],
  iconAnchor:[7,7]
});
var dIcon = L.divIcon({
  html:'<div style="background:#DC2626;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',
  iconSize:[14,14],
  iconAnchor:[7,7]
});

var vehicleTypes = <?= json_encode(array_map(fn($vt)=>[
  'id'         => (int)$vt['id'],
  'name'       => $vt['name'],
  'max_weight' => (float)$vt['max_weight'],
  'base_fee'   => (float)$vt['base_fee'],
  'fee_per_km' => (float)$vt['fee_per_km'],
], $vehicle_types)) ?>;

function updateSubmitState(ready, message, hintText) {
  var submitBtn = document.getElementById('btn-submit-order');
  var routeHint = document.getElementById('route-hint');
  if (!submitBtn || !routeHint) return;

  submitBtn.disabled = !ready;
  submitBtn.innerHTML = message;

  if (hintText) {
    routeHint.style.display = 'block';
    routeHint.innerHTML = hintText;
  } else {
    routeHint.style.display = 'none';
  }
}

function clearRoute() {
  if (routeLine) {
    map.removeLayer(routeLine);
    routeLine = null;
  }
}

function fetchOsrmRoute(mapObj, lat1, lng1, lat2, lng2, callback) {
  routeRequestId++;
  var currentRequestId = routeRequestId;

  clearRoute();

  var url =
    'https://router.project-osrm.org/route/v1/driving/' +
    lng1 + ',' + lat1 + ';' + lng2 + ',' + lat2 +
    '?overview=full&geometries=geojson';

  fetch(url)
    .then(function(res) {
      if (!res.ok) throw new Error('OSRM request failed');
      return res.json();
    })
    .then(function(data) {
      if (currentRequestId !== routeRequestId) return;

      if (!data.routes || !data.routes.length) {
        throw new Error('No route found');
      }

      var route = data.routes[0];
      var coords = route.geometry.coordinates.map(function(c) {
        return [c[1], c[0]];
      });

      routeLine = L.polyline(coords, {
        color: '#F97316',
        weight: 4,
        opacity: 0.85
      }).addTo(mapObj);

      mapObj.fitBounds(routeLine.getBounds(), { padding: [30, 30] });

      var distKm = route.distance / 1000;
      var timeSec = route.duration;

      if (callback) callback(routeLine, distKm, timeSec, false);
    })
    .catch(function() {
      if (currentRequestId !== routeRequestId) return;

      var fallbackDist = haversineKm(lat1, lng1, lat2, lng2);

      routeLine = L.polyline([[lat1, lng1], [lat2, lng2]], {
        color:'#F97316',
        weight:3,
        dashArray:'8 6'
      }).addTo(mapObj);

      mapObj.fitBounds(routeLine.getBounds(), { padding:[30,30] });

      if (callback) callback(routeLine, fallbackDist, 0, true);
    });
}

function setMarker(type, lat, lng, label) {
  if (markers[type]) map.removeLayer(markers[type]);

  markers[type] = L.marker([lat, lng], {
    icon: type === 'pickup' ? pIcon : dIcon
  }).addTo(map).bindPopup(label).openPopup();

  if (markers.pickup && markers.delivery) {
    var p = markers.pickup.getLatLng();
    var d = markers.delivery.getLatLng();

    updateSubmitState(
      false,
      '<i class="bi bi-hourglass-split"></i> Đang tính quãng đường...',
      '<i class="bi bi-info-circle me-1"></i>Đang tính quãng đường thực tế...'
    );

    fetchOsrmRoute(map, p.lat, p.lng, d.lat, d.lng, function(layer, distKm, timeSec, isFallback) {
      document.getElementById('distance_km').value = distKm.toFixed(2);
      document.getElementById('dist-display').textContent = distKm.toFixed(1) + ' km';
      calcFee();

      if (distKm > 0) {
        if (isFallback) {
          updateSubmitState(
            true,
            '<i class="bi bi-send"></i> Gửi đơn vận chuyển',
            '<i class="bi bi-exclamation-triangle me-1"></i>Đang dùng quãng đường ước tính đường thẳng do không lấy được tuyến thực tế.'
          );
        } else {
          updateSubmitState(
            true,
            '<i class="bi bi-send"></i> Gửi đơn vận chuyển',
            ''
          );
        }
      } else {
        updateSubmitState(
          false,
          '<i class="bi bi-exclamation-circle"></i> Không tính được quãng đường',
          '<i class="bi bi-exclamation-triangle me-1"></i>Không tính được quãng đường. Vui lòng chọn lại địa chỉ.'
        );
      }
    });
  } else {
    map.setView([lat, lng], 14);
    updateSubmitState(
      false,
      '<i class="bi bi-hourglass-split"></i> Đang tính quãng đường...',
      '<i class="bi bi-info-circle me-1"></i>Vui lòng chọn cả điểm nhận và điểm giao để kích hoạt nút gửi'
    );
  }
}

var searchTimers = {};

function searchAddress(input, type) {
  var q = input.value.trim();
  var listEl = document.getElementById(type + '_list');

  clearTimeout(searchTimers[type]);

  if (q.length < 3) {
    listEl.style.display = 'none';
    return;
  }

  searchTimers[type] = setTimeout(function () {
    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q + ', Việt Nam') + '&limit=5')
      .then(function (r) { return r.json(); })
      .then(function (data) {
        listEl.innerHTML = '';

        if (!data.length) {
          listEl.style.display = 'none';
          return;
        }

        data.forEach(function (item) {
          var div = document.createElement('div');
          div.textContent = item.display_name;
          div.onclick = function () {
            input.value = item.display_name;
            document.getElementById(type + '_lat').value = item.lat;
            document.getElementById(type + '_lng').value = item.lon;
            document.getElementById(type + '_name').value = item.display_name.split(',')[0];
            listEl.style.display = 'none';

            setMarker(
              type,
              parseFloat(item.lat),
              parseFloat(item.lon),
              item.display_name.split(',')[0]
            );
          };
          listEl.appendChild(div);
        });

        listEl.style.display = 'block';
      })
      .catch(function () {
        listEl.style.display = 'none';
      });
  }, 400);
}

document.addEventListener('click', function (e) {
  if (!e.target.closest('.input-wrap')) {
    document.querySelectorAll('.autocomplete-list').forEach(function (el) {
      el.style.display = 'none';
    });
  }
});

function onWeightChange() {
  var weight = parseFloat(document.getElementById('cargo_weight').value) || 0;
  var sel    = document.getElementById('vehicle_type_id');
  var hint   = document.getElementById('vehicle-suggest');

  if (!hint) return;

  if (weight <= 0) {
    hint.innerHTML = '';
    calcFee();
    return;
  }

  var suitable = vehicleTypes
    .filter(function (v) { return v.max_weight >= weight; })
    .sort(function (a, b) { return a.max_weight - b.max_weight; });

  if (suitable.length === 0) {
    hint.innerHTML = '<span style="color:#DC2626"><i class="bi bi-exclamation-circle me-1"></i>Khối lượng vượt quá tải trọng tối đa của tất cả loại xe!</span>';
    sel.value = '';
    document.getElementById('fee-display').textContent = 'Vượt tải trọng!';
    document.getElementById('fee-detail').textContent = 'Không có loại xe phù hợp';
    document.getElementById('estimated_fee').value = 0;
    document.getElementById('base-display').textContent = '—';
    document.getElementById('pkm-display').textContent = '—';
    return;
  }

  var best = suitable[0];
  sel.value = String(best.id);

  hint.innerHTML =
    '<span style="color:#16A34A"><i class="bi bi-lightbulb me-1"></i>Gợi ý: <strong>' +
    best.name +
    '</strong> phù hợp với hàng ' +
    weight +
    'kg</span>';

  calcFee();
}

function calcFee() {
  var sel    = document.getElementById('vehicle_type_id');
  var opt    = sel.options[sel.selectedIndex];
  var dist   = parseFloat(document.getElementById('distance_km').value) || 0;
  var weight = parseFloat(document.getElementById('cargo_weight').value) || 0;

  if (!opt || !opt.dataset.base) {
    document.getElementById('fee-display').textContent = '—';
    document.getElementById('fee-detail').textContent = '';
    document.getElementById('base-display').textContent = '—';
    document.getElementById('pkm-display').textContent = '—';
    document.getElementById('estimated_fee').value = '';
    return;
  }

  var base = parseFloat(opt.dataset.base);
  var pkm  = parseFloat(opt.dataset.pkm);
  var maxW = parseFloat(opt.dataset.max);

  if (weight > maxW) {
    document.getElementById('fee-display').textContent = 'Vượt tải trọng!';
    document.getElementById('fee-detail').textContent = 'Khối lượng ' + weight + 'kg vượt tải trọng tối đa ' + maxW + 'kg';
    document.getElementById('estimated_fee').value = 0;
    document.getElementById('base-display').textContent = fmt(base) + 'đ';
    document.getElementById('pkm-display').textContent = '—';
    return;
  }

  if (!dist) {
    document.getElementById('fee-display').textContent = '—';
    document.getElementById('fee-detail').textContent = 'Chọn địa chỉ để tính phí';
    document.getElementById('base-display').textContent = fmt(base) + 'đ';
    document.getElementById('pkm-display').textContent = '—';
    document.getElementById('estimated_fee').value = '';
    return;
  }

  var total = base + pkm * dist;

  document.getElementById('fee-display').textContent = fmt(total) + 'đ';
  document.getElementById('fee-detail').textContent = fmt(base) + 'đ + ' + fmt(pkm) + 'đ × ' + dist.toFixed(1) + 'km';
  document.getElementById('base-display').textContent = fmt(base) + 'đ';
  document.getElementById('pkm-display').textContent = fmt(pkm * dist) + 'đ';
  document.getElementById('estimated_fee').value = Math.round(total);
}
<?php endif; ?>

<?php if ($action === 'order_detail' && $order_detail): ?>
var dmap = L.map('detail-map').setView([<?= $order_detail['pickup_lat'] ?>,<?= $order_detail['pickup_lng'] ?>],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(dmap);
var pI = L.divIcon({html:'<div style="background:#16A34A;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',iconSize:[14,14],iconAnchor:[7,7]});
var dI = L.divIcon({html:'<div style="background:#DC2626;width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>',iconSize:[14,14],iconAnchor:[7,7]});
L.marker([<?= $order_detail['pickup_lat'] ?>,<?= $order_detail['pickup_lng'] ?>],{icon:pI}).addTo(dmap).bindPopup('Điểm nhận');
L.marker([<?= $order_detail['delivery_lat'] ?>,<?= $order_detail['delivery_lng'] ?>],{icon:dI}).addTo(dmap).bindPopup('Điểm giao');

(function(){
  var lat1 = <?= $order_detail['pickup_lat'] ?>;
  var lng1 = <?= $order_detail['pickup_lng'] ?>;
  var lat2 = <?= $order_detail['delivery_lat'] ?>;
  var lng2 = <?= $order_detail['delivery_lng'] ?>;

  var url =
    'https://router.project-osrm.org/route/v1/driving/' +
    lng1 + ',' + lat1 + ';' + lng2 + ',' + lat2 +
    '?overview=full&geometries=geojson';

  fetch(url)
    .then(function(res){
      if(!res.ok) throw new Error();
      return res.json();
    })
    .then(function(data){
      if(!data.routes || !data.routes.length) throw new Error();

      var coords = data.routes[0].geometry.coordinates.map(function(c){
        return [c[1], c[0]];
      });

      var line = L.polyline(coords,{color:'#F97316',weight:4,opacity:0.85}).addTo(dmap);
      dmap.fitBounds(line.getBounds(),{padding:[30,30]});
    })
    .catch(function(){
      var line = L.polyline([[lat1,lng1],[lat2,lng2]],{color:'#F97316',weight:3,dashArray:'8 6'}).addTo(dmap);
      dmap.fitBounds(line.getBounds(),{padding:[30,30]});
    });
})();
<?php endif; ?>
</script>
</body>
</html>