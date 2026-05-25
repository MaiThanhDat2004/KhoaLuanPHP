<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng ký – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root { --navy:#1A3C5E; --navy-dark:#0F2942; --orange:#F97316; --orange-hover:#EA6A0A; --bg:#F1F5F9; }
    body { background:var(--bg); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:'Segoe UI',sans-serif; padding: 32px 0; }
    .reg-wrapper { width:560px; background:#fff; border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,0.13); overflow:hidden; }
    .reg-header { background:linear-gradient(135deg,var(--navy-dark),var(--navy)); padding:32px 40px; color:#fff; }
    .reg-header .brand-icon { width:52px;height:52px;background:var(--orange);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:14px;box-shadow:0 6px 18px rgba(249,115,22,.4); }
    .reg-header h2 { font-size:1.4rem;font-weight:700;margin-bottom:4px; }
    .reg-header p  { font-size:.85rem;opacity:.75;margin:0; }
    .reg-body { padding:36px 40px; }
    .form-label { font-size:.85rem;font-weight:600;color:#374151;margin-bottom:6px; }
    .form-control,.form-select { border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:.93rem;transition:border-color .2s,box-shadow .2s; }
    .form-control:focus,.form-select:focus { border-color:var(--navy);box-shadow:0 0 0 3px rgba(26,60,94,.1); }
    .section-title { font-size:.8rem;font-weight:700;color:var(--orange);text-transform:uppercase;letter-spacing:.06em;margin:20px 0 14px;display:flex;align-items:center;gap:8px; }
    .section-title::after { content:'';flex:1;height:1px;background:#f0f0f0; }
    .btn-register { background:var(--orange);border:none;color:#fff;border-radius:10px;padding:12px;font-size:1rem;font-weight:600;width:100%;margin-top:4px;transition:background .2s,transform .1s; }
    .btn-register:hover { background:var(--orange-hover);transform:translateY(-1px); }
    .login-link { text-align:center;font-size:.88rem;color:#6b7280;margin-top:16px; }
    .login-link a { color:var(--orange);font-weight:600;text-decoration:none; }
    .alert { border-radius:10px;font-size:.88rem;padding:10px 14px; }
    #company-row { display:none; }
  </style>
</head>
<body>
<div class="reg-wrapper">
  <div class="reg-header">
    <div class="brand-icon"><i class="bi bi-truck-front-fill"></i></div>
    <h2>Tạo tài khoản mới</h2>
    <p>Đăng ký để sử dụng dịch vụ vận chuyển</p>
  </div>
  <div class="reg-body">

    <?php if ($error): ?>
      <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
        <a href="index.php?page=login" class="fw-bold ms-1">Đăng nhập</a>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register">

      <div class="section-title">Thông tin cá nhân</div>
      <div class="mb-3">
        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control" placeholder="Nguyễn Văn A"
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="email@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="col-6">
          <label class="form-label">Số điện thoại</label>
          <input type="text" name="phone" class="form-control" placeholder="09xxxxxxxx"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
      </div>

      <div class="section-title">Loại tài khoản</div>
      <div class="mb-3">
        <select name="customer_type" id="customer_type" class="form-select" onchange="toggleCompany(this.value)">
          <option value="individual">Cá nhân</option>
          <option value="business" <?= (($_POST['customer_type'] ?? '') === 'business') ? 'selected' : '' ?>>Doanh nghiệp</option>
        </select>
      </div>
      <div class="mb-3" id="company-row">
        <label class="form-label">Tên công ty</label>
        <input type="text" name="company_name" class="form-control" placeholder="Công ty TNHH ..."
               value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>">
      </div>

      <div class="section-title">Bảo mật</div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
        </div>
        <div class="col-6">
          <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu" required>
        </div>
      </div>

      <button type="submit" class="btn-register">
        <i class="bi bi-person-plus me-2"></i>Đăng ký tài khoản
      </button>
    </form>

    <div class="login-link">Đã có tài khoản? <a href="index.php?page=login">Đăng nhập</a></div>
  </div>
</div>
<script>
function toggleCompany(val) {
  document.getElementById('company-row').style.display = val === 'business' ? 'block' : 'none';
}
// Giữ trạng thái khi submit lỗi
toggleCompany('<?= $_POST['customer_type'] ?? 'individual' ?>');
</script>
</body>
</html>