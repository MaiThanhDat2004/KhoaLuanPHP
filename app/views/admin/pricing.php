<?php
$page_title  = 'Bảng giá';
$active_menu = 'admin_pricing';
ob_start();
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="page-header">
  <div>
    <h4>Bảng giá vận chuyển</h4>
    <p>Cập nhật giá cho từng loại phương tiện</p>
  </div>
</div>

<div style="background:linear-gradient(135deg,#EFF6FF,#F0FDF4);border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:flex-start;gap:12px">
  <i class="bi bi-info-circle-fill" style="color:var(--navy);font-size:1.1rem;margin-top:2px;flex-shrink:0"></i>
  <p style="margin:0;font-size:.85rem;color:#374151;line-height:1.6">
    Giá vận chuyển được tính theo công thức: <strong>Tổng phí = Phí cơ bản + (Phí/km × Số km)</strong>.<br>
    Thay đổi giá sẽ áp dụng cho tất cả đơn hàng mới tạo sau khi lưu.
  </p>
</div>

<div class="card-custom">
  <form method="POST" action="index.php?page=admin_pricing">
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:0;align-items:center;padding:10px 0;border-bottom:2px solid #f0f0f0">
      <?php foreach(['Loại phương tiện','Phí cơ bản (VNĐ)','Phí mỗi km (VNĐ)','Ví dụ tính giá'] as $h): ?>
        <span style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af"><?= $h ?></span>
      <?php endforeach; ?>
    </div>

    <?php foreach ($types as $i => $t): ?>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:0;align-items:center;padding:18px 0;border-bottom:1px solid #f3f4f6">
      <input type="hidden" name="id[]" value="<?= $t['id'] ?>">
      <div>
        <strong style="font-size:.95rem;color:var(--navy);display:block"><?= htmlspecialchars($t['name']) ?></strong>
        <small style="font-size:.78rem;color:#9ca3af">Tải trọng tối đa: <?= number_format($t['max_weight']) ?> kg</small>
      </div>
      <div class="pe-4">
        <div style="position:relative">
          <input type="number" name="base_fee[]" class="form-control" value="<?= $t['base_fee'] ?>" min="0" step="1000" oninput="updatePreview(<?= $i ?>)" style="padding-right:36px">
          <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:.8rem;color:#9ca3af;pointer-events:none">đ</span>
        </div>
      </div>
      <div class="pe-4">
        <div style="position:relative">
          <input type="number" name="fee_per_km[]" class="form-control" value="<?= $t['fee_per_km'] ?>" min="0" step="1000" oninput="updatePreview(<?= $i ?>)" style="padding-right:50px">
          <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:.8rem;color:#9ca3af;pointer-events:none">đ/km</span>
        </div>
      </div>
      <div>
        <div style="font-size:.82rem;color:#6b7280">
          10 km → <strong id="p10-<?= $i ?>"><?= number_format($t['base_fee']+$t['fee_per_km']*10) ?>đ</strong><br>
          30 km → <strong id="p30-<?= $i ?>"><?= number_format($t['base_fee']+$t['fee_per_km']*30) ?>đ</strong>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="mt-4 pt-2" style="border-top:1px solid #f0f0f0">
      <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Lưu bảng giá</button>
    </div>
  </form>
</div>

<?php
$content = ob_get_clean();
$extra_js = <<<'JS'
<script>
function getRowInputs(idx){
  var rows=document.querySelectorAll('[name="base_fee[]"],[name="fee_per_km[]"]');
  var allBase=document.querySelectorAll('[name="base_fee[]"]');
  var allPkm=document.querySelectorAll('[name="fee_per_km[]"]');
  return{base:parseFloat(allBase[idx].value)||0,pkm:parseFloat(allPkm[idx].value)||0};
}
function updatePreview(idx){
  var{base,pkm}=getRowInputs(idx);
  document.getElementById('p10-'+idx).textContent=fmt(base+pkm*10)+'đ';
  document.getElementById('p30-'+idx).textContent=fmt(base+pkm*30)+'đ';
}
function fmt(n){return Math.round(n).toLocaleString('vi-VN');}
</script>
JS;
include 'app/views/layouts/admin.php';