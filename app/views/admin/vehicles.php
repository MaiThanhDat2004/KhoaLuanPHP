<?php
$page_title  = 'Quản lý phương tiện';
$active_menu = 'admin_vehicles';
ob_start();
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($action === 'create' || $action === 'edit'): ?>
<div class="page-header">
  <h4><?= $action==='create'?'Thêm phương tiện':'Chỉnh sửa phương tiện' ?></h4>
  <a href="index.php?page=admin_vehicles" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>
<div class="card-custom" style="max-width:560px">
  <form method="POST" action="index.php?page=admin_vehicles">
    <input type="hidden" name="act" value="<?= $action==='create'?'create':'update' ?>">
    <?php if($action==='edit'): ?><input type="hidden" name="id" value="<?= $edit_vehicle['id'] ?>"><?php endif; ?>
    <div class="section-title">Thông tin xe</div>
    <div class="mb-3">
      <label class="form-label">Biển số xe <span class="text-danger">*</span></label>
      <input type="text" name="license_plate" class="form-control" placeholder="VD: 29H-12345"
             style="text-transform:uppercase;font-family:monospace;font-size:1rem;font-weight:700"
             value="<?= htmlspecialchars($edit_vehicle['license_plate']??$_POST['license_plate']??'') ?>"
             <?= $action==='edit'?'readonly':'required' ?>>
    </div>
    <div class="mb-3">
      <label class="form-label">Loại phương tiện <span class="text-danger">*</span></label>
      <select name="vehicle_type_id" class="form-select" required>
        <option value="">-- Chọn loại xe --</option>
        <?php foreach($vehicle_types as $vt): ?>
          <option value="<?= $vt['id'] ?>" <?= (($edit_vehicle['vehicle_type_id']??'')==$vt['id'])?'selected':'' ?>>
            <?= htmlspecialchars($vt['name']) ?> (tải trọng: <?= number_format($vt['max_weight']) ?> kg)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Hãng xe / Model</label>
      <input type="text" name="model" class="form-control" placeholder="VD: Honda Wave, Thaco Kia K165..."
             value="<?= htmlspecialchars($edit_vehicle['model']??'') ?>">
    </div>
    <?php if($action==='edit'): ?>
    <div class="mb-4">
      <label class="form-label">Trạng thái</label>
      <select name="status" class="form-select">
        <option value="available"   <?= $edit_vehicle['status']==='available'  ?'selected':'' ?>>Sẵn sàng</option>
        <option value="in_use"      <?= $edit_vehicle['status']==='in_use'     ?'selected':'' ?>>Đang sử dụng</option>
        <option value="maintenance" <?= $edit_vehicle['status']==='maintenance'?'selected':'' ?>>Đang bảo dưỡng</option>
      </select>
    </div>
    <?php endif; ?>
    <button type="submit" class="btn-primary-custom">
      <i class="bi bi-<?= $action==='create'?'plus-lg':'check-lg' ?>"></i>
      <?= $action==='create'?'Thêm phương tiện':'Lưu thay đổi' ?>
    </button>
  </form>
</div>

<?php else: ?>
<div class="page-header">
  <h4>Phương tiện <span class="text-muted fw-normal" style="font-size:1rem">(<?= count($vehicles) ?>)</span></h4>
  <a href="index.php?page=admin_vehicles&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Thêm phương tiện</a>
</div>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-2 align-items-end">
    <input type="hidden" name="page" value="admin_vehicles">
    <div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="Tìm biển số, model, loại xe..." value="<?= htmlspecialchars($search) ?>"></div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Tất cả trạng thái</option>
        <option value="available"   <?= $filter_status==='available'  ?'selected':'' ?>>Sẵn sàng</option>
        <option value="in_use"      <?= $filter_status==='in_use'     ?'selected':'' ?>>Đang sử dụng</option>
        <option value="maintenance" <?= $filter_status==='maintenance'?'selected':'' ?>>Bảo dưỡng</option>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn-primary-custom"><i class="bi bi-search"></i> Tìm</button>
      <a href="index.php?page=admin_vehicles" class="btn-secondary-custom ms-1">Xóa lọc</a>
    </div>
  </form>
</div>
<div class="card-custom">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>#</th><th>Biển số</th><th>Loại xe</th><th>Model</th><th>Tải trọng</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
      <tbody>
      <?php if(empty($vehicles)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Không có phương tiện nào</td></tr>
      <?php else: ?>
      <?php foreach($vehicles as $i=>$v):
        $sl=['available'=>['Sẵn sàng','status-active'],'in_use'=>['Đang dùng',''],'maintenance'=>['Bảo dưỡng','status-locked']];
        [$label,$cls]=$sl[$v['status']]??[$v['status'],''];
      ?>
      <tr>
        <td class="text-muted"><?= $i+1 ?></td>
        <td><span class="plate-badge"><?= htmlspecialchars($v['license_plate']) ?></span></td>
        <td><?= htmlspecialchars($v['type_name']) ?></td>
        <td><?= htmlspecialchars($v['model']?:'—') ?></td>
        <td><span class="weight-badge"><i class="bi bi-speedometer2 me-1"></i><?= number_format($v['max_weight']) ?> kg</span></td>
        <td><span class="badge-status <?= $cls ?>"><?= $label ?></span></td>
        <td>
          <a href="index.php?page=admin_vehicles&action=edit&id=<?= $v['id'] ?>" class="btn-icon btn-edit"><i class="bi bi-pencil"></i></a>
          <form method="POST" action="index.php?page=admin_vehicles" style="display:inline" onsubmit="return confirm('Xóa xe <?= htmlspecialchars($v['license_plate']) ?>?')">
            <input type="hidden" name="act" value="delete">
            <input type="hidden" name="id" value="<?= $v['id'] ?>">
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