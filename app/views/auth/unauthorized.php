<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Không có quyền truy cập – <?= APP_NAME ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--navy:#1A3C5E;--orange:#F97316;--bg:#F1F5F9;}
    body{background:var(--bg);font-family:'Segoe UI',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;}
    .box{background:#fff;border-radius:20px;padding:48px 40px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.1);max-width:440px;width:100%;}
    .icon-wrap{width:80px;height:80px;background:#FEF2F2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:2.2rem;color:#DC2626;}
    h2{font-size:1.4rem;font-weight:700;color:var(--navy);margin-bottom:10px;}
    p{font-size:.9rem;color:#6b7280;margin-bottom:28px;line-height:1.6;}
    .btn-back{background:var(--orange);border:none;color:#fff;border-radius:10px;padding:11px 28px;font-size:.95rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .2s;}
    .btn-back:hover{background:#EA6A0A;color:#fff;}
    .btn-logout{background:#F1F5F9;border:none;color:#374151;border-radius:10px;padding:11px 28px;font-size:.95rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .2s;margin-left:10px;}
    .btn-logout:hover{background:#e2e8f0;color:#374151;}
  </style>
</head>
<body>
<div class="box">
  <div class="icon-wrap"><i class="bi bi-shield-lock-fill"></i></div>
  <h2>Không có quyền truy cập</h2>
  <p>Bạn không có quyền truy cập vào trang này. Vui lòng quay lại trang chính hoặc đăng nhập bằng tài khoản phù hợp.</p>
  <a href="index.php?page=dashboard" class="btn-back"><i class="bi bi-house"></i> Về trang chính</a>
  <a href="index.php?page=logout" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Đăng xuất</a>
</div>
</body>
</html>