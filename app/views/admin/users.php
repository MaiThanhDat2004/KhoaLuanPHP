<?php
$page_title  = 'Quản lý tài khoản';
$active_menu = 'admin_users';
ob_start();
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($action === 'create' || $action === 'edit'): ?>
<div class="page-header">
  <h4><?= $action === 'create' ? 'Thêm tài khoản mới' : 'Chỉnh sửa tài khoản' ?></h4>
  <a href="index.php?page=admin_users" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Quay lại</a>
</div>
<div class="card-custom" style="max-width:600px">
  <form method="POST" action="index.php?page=admin_users">
    <input type="hidden" name="act" value="<?= $action === 'create' ? 'create' : 'update' ?>">
    <?php if ($action === 'edit'): ?><input type="hidden" name="id" value="<?= $edit_user['id'] ?>"><?php endif; ?>

    <div class="section-title">Thông tin cơ bản</div>
    <div class="mb-3">
      <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
      <input type="text" name="full_name" class="form-control" required
             value="<?= htmlspecialchars($edit_user['full_name'] ?? $_POST['full_name'] ?? '') ?>">
    </div>
    <div class="row g-3 mb-3">
      <div class="col-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control"
               <?= $action === 'edit' ? 'readonly' : 'required' ?>
               value="<?= htmlspecialchars($edit_user['email'] ?? $_POST['email'] ?? '') ?>">
      </div>
      <div class="col-6">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($edit_user['phone'] ?? '') ?>">
      </div>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-6">
        <label class="form-label">Vai trò <span class="text-danger">*</span></label>
        <select name="role" class="form-select" required>
          <?php foreach(['admin'=>'Quản trị viên','coordinator'=>'Điều phối','driver'=>'Tài xế','accountant'=>'Kế toán','customer'=>'Khách hàng'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= (($edit_user['role']??'')===$v)?'selected':'' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if ($action === 'edit'): ?>
      <div class="col-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
          <option value="active" <?= $edit_user['status']==='active'?'selected':'' ?>>Hoạt động</option>
          <option value="locked" <?= $edit_user['status']==='locked'?'selected':'' ?>>Đã khóa</option>
        </select>
      </div>
      <?php endif; ?>
    </div>
    <div class="section-title">Bảo mật</div>
    <div class="mb-4">
      <label class="form-label"><?= $action==='create' ? 'Mật khẩu <span class="text-danger">*</span>' : 'Đổi mật khẩu <small class="text-muted fw-normal">(để trống nếu không đổi)</small>' ?></label>
      <input type="password" name="password" class="form-control"
             placeholder="<?= $action==='create'?'Tối thiểu 6 ký tự':'Nhập mật khẩu mới...' ?>"
             <?= $action==='create'?'required':'' ?>>
    </div>
    <button type="submit" class="btn-primary-custom">
      <i class="bi bi-<?= $action==='create'?'person-plus':'check-lg' ?>"></i>
      <?= $action==='create'?'Tạo tài khoản':'Lưu thay đổi' ?>
    </button>
  </form>
</div>

<?php else: ?>
<div class="page-header">
  <h4>Tài khoản người dùng <span class="text-muted fw-normal" style="font-size:1rem">(<?= count($users) ?>)</span></h4>
  <a href="index.php?page=admin_users&action=create" class="btn-primary-custom"><i class="bi bi-person-plus"></i> Thêm tài khoản</a>
</div>
<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-2 align-items-end">
    <input type="hidden" name="page" value="admin_users">
    <div class="col-md-5">
      <input type="text" name="search" class="form-control" placeholder="Tìm theo tên, email, SĐT..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
      <select name="role" class="form-select">
        <option value="">Tất cả vai trò</option>
        <?php foreach(['admin'=>'Quản trị viên','coordinator'=>'Điều phối','driver'=>'Tài xế','accountant'=>'Kế toán','customer'=>'Khách hàng'] as $v=>$l): ?>
          <option value="<?= $v ?>" <?= $filter_role===$v?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn-primary-custom"><i class="bi bi-search"></i> Tìm</button>
      <a href="index.php?page=admin_users" class="btn-secondary-custom ms-1">Xóa lọc</a>
    </div>
  </form>
</div>
<div class="card-custom">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>#</th><th>Họ và tên</th><th>Email</th><th>Điện thoại</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>
      <tbody>
      <?php if(empty($users)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Không có tài khoản nào</td></tr>
      <?php else: ?>
      <?php
      $role_labels=['admin'=>'Quản trị viên','coordinator'=>'Điều phối','driver'=>'Tài xế','accountant'=>'Kế toán','customer'=>'Khách hàng'];
      foreach($users as $i=>$u): ?>
      <tr>
        <td class="text-muted"><?= $i+1 ?></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0"><?= mb_substr($u['full_name'],0,1) ?></div>
            <span><?= htmlspecialchars($u['full_name']) ?></span>
          </div>
        </td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone']?:'—') ?></td>
        <td><span class="badge-role role-<?= $u['role'] ?>"><?= $role_labels[$u['role']]??$u['role'] ?></span></td>
        <td><span class="badge-status status-<?= $u['status'] ?>"><?= $u['status']==='active'?'Hoạt động':'Đã khóa' ?></span></td>
        <td class="text-muted" style="font-size:.82rem"><?= date('d/m/Y',strtotime($u['created_at'])) ?></td>
        <td>
          <a href="index.php?page=admin_users&action=edit&id=<?= $u['id'] ?>" class="btn-icon btn-edit" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
          <form method="POST" action="index.php?page=admin_users" style="display:inline" onsubmit="return confirm('<?= $u['status']==='active'?'Khóa':'Mở khóa' ?> tài khoản này?')">
            <input type="hidden" name="act" value="toggle_status">
            <input type="hidden" name="id" value="<?= $u['id'] ?>">
            <input type="hidden" name="new_status" value="<?= $u['status']==='active'?'locked':'active' ?>">
            <button type="submit" class="btn-icon <?= $u['status']==='active'?'btn-lock':'btn-unlock' ?>"><i class="bi bi-<?= $u['status']==='active'?'lock':'unlock' ?>"></i></button>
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