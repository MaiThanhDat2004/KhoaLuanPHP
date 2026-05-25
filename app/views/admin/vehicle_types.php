<?php
$page_title  = 'Loại phương tiện';
$active_menu = 'admin_vehicle_types';
ob_start();
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($action === 'create' || $action === 'edit'): ?>
<div class="page-header">
  <h4><?= $action==='create'?'Thêm loại phương tiện':'Chỉnh sửa loại phương tiện' ?></h4>
  <a href="index.php?page=admin_vehicle_types" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>
<div class="card-custom" style="max-width:560px">
  <form method="POST" action="index.php?page=admin_vehicle_types">
    <input type="hidden" name="act" value="<?= $action==='create'?'create':'update' ?>">
    <?php if($action==='edit'): ?><input type="hidden" name="id" value="<?= $edit_type['id'] ?>"><?php endif; ?>
    <div class="section-title">Thông tin loại xe</div>
    <div class="mb-3">
      <label class="form-label">Tên loại xe <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" required placeholder="VD: Xe tải nhỏ"
             value="<?= htmlspecialchars($edit_type['name']??$_POST['name']??'') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Tải trọng tối đa (kg) <span class="text-danger">*</span></label>
      <input type="number" name="max_weight" class="form-control" required min="1"
             value="<?= htmlspecialchars($edit_type['max_weight']??$_POST['max_weight']??'') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Mô tả</label>
      <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($edit_type['description']??'') ?></textarea>
    </div>
    <div class="section-title">Bảng giá</div>
    <div class="row g-3 mb-4">
      <div class="col-6">
        <label class="form-label">Phí cơ bản (VNĐ) <span class="text-danger">*</span></label>
        <input type="number" name="base_fee" class="form-control" required min="0"
               value="<?= htmlspecialchars($edit_type['base_fee']??$_POST['base_fee']??'') ?>">
      </div>
      <div class="col-6">
        <label class="form-label">Phí/km (VNĐ) <span class="text-danger">*</span></label>
        <input type="number" name="fee_per_km" class="form-control" required min="0"
               value="<?= htmlspecialchars($edit_type['fee_per_km']??$_POST['fee_per_km']??'') ?>">
      </div>
    </div>
    <button type="submit" class="btn-primary-custom">
      <i class="bi bi-<?= $action==='create'?'plus-lg':'check-lg' ?>"></i>
      <?= $action==='create'?'Thêm loại xe':'Lưu thay đổi' ?>
    </button>
  </form>
</div>

<?php else: ?>
<div class="page-header">
  <h4>Loại phương tiện <span class="text-muted fw-normal" style="font-size:1rem">(<?= count($types) ?>)</span></h4>
  <a href="index.php?page=admin_vehicle_types&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Thêm loại xe</a>
</div>
<div class="card-custom">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>#</th><th>Tên loại xe</th><th>Tải trọng tối đa</th><th>Phí cơ bản</th><th>Phí/km</th><th>Số xe</th><th>Thao tác</th></tr></thead>
      <tbody>
      <?php if(empty($types)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Chưa có loại phương tiện nào</td></tr>
      <?php else: ?>
      <?php foreach($types as $i=>$t): ?>
      <tr>
        <td class="text-muted"><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($t['name']) ?></strong>
          <?php if($t['description']): ?><div style="font-size:.78rem;color:#9ca3af"><?= htmlspecialchars($t['description']) ?></div><?php endif; ?>
        </td>
        <td><?= number_format($t['max_weight']) ?> kg</td>
        <td><span class="price-pill"><?= number_format($t['base_fee']) ?>đ</span></td>
        <td><span class="price-pill"><?= number_format($t['fee_per_km']) ?>đ/km</span></td>
        <td><span style="background:#F1F5F9;color:#374151;padding:3px 10px;border-radius:20px;font-size:.8rem"><?= $t['vehicle_count'] ?> xe</span></td>
        <td>
          <a href="index.php?page=admin_vehicle_types&action=edit&id=<?= $t['id'] ?>" class="btn-icon btn-edit"><i class="bi bi-pencil"></i></a>
          <form method="POST" action="index.php?page=admin_vehicle_types" style="display:inline" onsubmit="return confirm('Xóa loại xe <?= htmlspecialchars($t['name']) ?>?')">
            <input type="hidden" name="act" value="delete">
            <input type="hidden" name="id" value="<?= $t['id'] ?>">
            <button type="submit" class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'app/views/layouts/admin.php';