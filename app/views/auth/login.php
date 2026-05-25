<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --navy:   #1A3C5E;
      --navy-dark: #0F2942;
      --orange: #F97316;
      --orange-hover: #EA6A0A;
      --bg:     #F1F5F9;
    }
    body {
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-wrapper {
      display: flex;
      width: 900px;
      min-height: 520px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    /* Panel trái */
    .login-brand {
      width: 42%;
      background: linear-gradient(160deg, var(--navy-dark) 0%, var(--navy) 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 30px;
      color: #fff;
      text-align: center;
    }
    .login-brand .brand-icon {
      width: 72px; height: 72px;
      background: var(--orange);
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      font-size: 36px;
      margin-bottom: 20px;
      box-shadow: 0 8px 24px rgba(249,115,22,0.4);
    }
    .login-brand h1 { font-size: 1.6rem; font-weight: 700; margin-bottom: 8px; }
    .login-brand p  { font-size: .9rem; opacity: .75; line-height: 1.6; }
    .brand-dots { display: flex; gap: 8px; margin-top: 32px; }
    .brand-dots span {
      width: 8px; height: 8px; border-radius: 50%;
      background: rgba(255,255,255,0.3);
    }
    .brand-dots span.active { background: var(--orange); width: 24px; border-radius: 4px; }

    /* Panel phải */
    .login-form-panel {
      width: 58%;
      background: #fff;
      padding: 48px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .login-form-panel h2 { font-size: 1.5rem; font-weight: 700; color: var(--navy); margin-bottom: 4px; }
    .login-form-panel .subtitle { color: #6b7280; font-size: .9rem; margin-bottom: 28px; }

    .form-label { font-size: .85rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control {
      border: 1.5px solid #e5e7eb;
      border-radius: 10px;
      padding: 11px 14px;
      font-size: .95rem;
      transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus {
      border-color: var(--navy);
      box-shadow: 0 0 0 3px rgba(26,60,94,.1);
    }
    .input-group .form-control { border-radius: 10px 0 0 10px; }
    .input-group .btn-toggle-pw {
      border: 1.5px solid #e5e7eb; border-left: none;
      border-radius: 0 10px 10px 0;
      background: #f9fafb; color: #6b7280;
      padding: 0 14px;
    }
    .btn-login {
      background: var(--orange);
      border: none; color: #fff;
      border-radius: 10px;
      padding: 12px;
      font-size: 1rem; font-weight: 600;
      width: 100%; margin-top: 8px;
      transition: background .2s, transform .1s;
    }
    .btn-login:hover { background: var(--orange-hover); transform: translateY(-1px); }
    .divider { text-align: center; color: #9ca3af; font-size: .85rem; margin: 18px 0; position: relative; }
    .divider::before, .divider::after {
      content: ''; position: absolute; top: 50%; width: 42%; height: 1px; background: #e5e7eb;
    }
    .divider::before { left: 0; } .divider::after { right: 0; }
    .register-link { text-align: center; font-size: .88rem; color: #6b7280; }
    .register-link a { color: var(--orange); font-weight: 600; text-decoration: none; }
    .register-link a:hover { text-decoration: underline; }
    .alert { border-radius: 10px; font-size: .88rem; padding: 10px 14px; }
  </style>
</head>
<body>
<div class="login-wrapper">

  <!-- Brand panel -->
  <div class="login-brand">
    <div class="brand-icon"><i class="bi bi-truck-front-fill"></i></div>
    <h1><?= APP_NAME ?></h1>
    <p>Hệ thống quản lý & tối ưu hóa vận chuyển hàng hóa toàn diện</p>
    <div class="brand-dots">
      <span class="active"></span><span></span><span></span>
    </div>
  </div>

  <!-- Form panel -->
  <div class="login-form-panel">
    <h2>Chào mừng trở lại</h2>
    <p class="subtitle">Đăng nhập để tiếp tục sử dụng hệ thống</p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="example@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <div class="input-group">
          <input type="password" name="password" id="pw" class="form-control" placeholder="Nhập mật khẩu" required>
          <button type="button" class="btn-toggle-pw" onclick="togglePw()">
            <i class="bi bi-eye" id="pw-icon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
      </button>
    </form>

    <div class="divider">hoặc</div>
    <div class="register-link">
      Chưa có tài khoản? <a href="index.php?page=register">Đăng ký ngay</a>
    </div>
  </div>
</div>

<script>
function togglePw() {
  const pw = document.getElementById('pw');
  const ic = document.getElementById('pw-icon');
  if (pw.type === 'password') {
    pw.type = 'text';
    ic.className = 'bi bi-eye-slash';
  } else {
    pw.type = 'password';
    ic.className = 'bi bi-eye';
  }
}
</script>
</body>
</html>