<?php
$page_title  = 'Cấu hình hệ thống';
$active_menu = 'admin_settings';
ob_start();
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="page-header">
  <div>
    <h4>Cấu hình hệ thống</h4>
    <p>Thông tin công ty và cài đặt chung của hệ thống</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-7">
    <form method="POST" action="index.php?page=admin_settings">
      <div class="card-custom mb-3">
        <div class="section-title"><i class="bi bi-building"></i> Thông tin công ty</div>
        <div class="mb-3">
          <label class="form-label">Tên công ty</label>
          <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($cfg['company_name']??'') ?>" oninput="updatePreview()">
        </div>
        <div class="mb-3">
          <label class="form-label">Địa chỉ</label>
          <input type="text" name="company_address" class="form-control" value="<?= htmlspecialchars($cfg['company_address']??'') ?>" oninput="updatePreview()">
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="company_phone" class="form-control" value="<?= htmlspecialchars($cfg['company_phone']??'') ?>" oninput="updatePreview()">
          </div>
          <div class="col-6">
            <label class="form-label">Email liên hệ</label>
            <input type="email" name="company_email" class="form-control" value="<?= htmlspecialchars($cfg['company_email']??'') ?>" oninput="updatePreview()">
          </div>
        </div>
        <div class="mb-1">
          <label class="form-label">Mã số thuế</label>
          <input type="text" name="company_tax" class="form-control" placeholder="Để trống nếu không có" value="<?= htmlspecialchars($cfg['company_tax']??'') ?>">
        </div>
      </div>
      <div class="card-custom mb-3">
        <div class="section-title"><i class="bi bi-sliders"></i> Cài đặt chung</div>
        <div class="mb-1">
          <label class="form-label">Đơn vị tiền tệ</label>
          <select name="currency" class="form-select">
            <option value="VNĐ" <?= ($cfg['currency']??'')==='VNĐ'?'selected':'' ?>>VNĐ – Việt Nam Đồng</option>
            <option value="USD" <?= ($cfg['currency']??'')==='USD'?'selected':'' ?>>USD – US Dollar</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Lưu cấu hình</button>
    </form>
  </div>

  <div class="col-md-5">
    <div class="card-custom">
      <div class="section-title"><i class="bi bi-eye"></i> Xem trước trên hóa đơn</div>
      <div style="background:linear-gradient(135deg,var(--navy-dark),var(--navy));border-radius:12px;padding:20px;color:#fff">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.15)">
          <div style="width:44px;height:44px;background:var(--orange);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0"><i class="bi bi-truck-front-fill"></i></div>
          <div>
            <div style="font-size:1.1rem;font-weight:700" id="prev-name"><?= htmlspecialchars($cfg['company_name']??'') ?></div>
            <div style="font-size:.78rem;opacity:.6">Hệ thống vận chuyển hàng hóa</div>
          </div>
        </div>
        <div style="font-size:.72rem;opacity:.6;text-transform:uppercase;letter-spacing:.06em;margin-bottom:2px">Địa chỉ</div>
        <div style="font-size:.95rem;font-weight:600;margin-bottom:12px" id="prev-address"><?= htmlspecialchars($cfg['company_address']??'—') ?></div>
        <div style="font-size:.72rem;opacity:.6;text-transform:uppercase;letter-spacing:.06em;margin-bottom:2px">Điện thoại</div>
        <div style="font-size:.95rem;font-weight:600;margin-bottom:12px" id="prev-phone"><?= htmlspecialchars($cfg['company_phone']??'—') ?></div>
        <div style="font-size:.72rem;opacity:.6;text-transform:uppercase;letter-spacing:.06em;margin-bottom:2px">Email</div>
        <div style="font-size:.95rem;font-weight:600" id="prev-email"><?= htmlspecialchars($cfg['company_email']??'—') ?></div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
$extra_js = <<<'JS'
<script>
function updatePreview(){
  var get=name=>document.querySelector('[name="'+name+'"]')?.value||'—';
  document.getElementById('prev-name').textContent    = get('company_name');
  document.getElementById('prev-address').textContent = get('company_address');
  document.getElementById('prev-phone').textContent   = get('company_phone');
  document.getElementById('prev-email').textContent   = get('company_email');
}
</script>
JS;
include 'app/views/layouts/admin.php';