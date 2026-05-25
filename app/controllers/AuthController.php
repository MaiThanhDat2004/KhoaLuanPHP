<?php
$page  = $_GET['page'] ?? 'login';
$error = '';
$success = '';

// ── ĐĂNG XUẤT ──────────────────────────────────────────────
if ($page === 'logout') {
    session_destroy();
    redirect('index.php?page=login');
}

// ── ĐĂNG NHẬP ──────────────────────────────────────────────
if ($page === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Vui lòng nhập đầy đủ email và mật khẩu.';
        } else {
            $user = UserModel::getByEmail($email);

            if (!$user) {
                $error = 'Email không tồn tại.';
            } elseif ($user['status'] === 'locked') {
                $error = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin.';
            } elseif (!password_verify($password, $user['password'])) {
                $error = 'Mật khẩu không đúng.';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];
                redirect('index.php?page=dashboard');
            }
        }
    }
    require_once 'app/views/auth/login.php';
}

// ── ĐĂNG KÝ (chỉ dành cho khách hàng) ─────────────────────
if ($page === 'register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';
        $type      = $_POST['customer_type'] ?? 'individual';
        $company   = trim($_POST['company_name'] ?? '');

        if (empty($full_name) || empty($email) || empty($password)) {
            $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email không hợp lệ.';
        } elseif (strlen($password) < 6) {
            $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($password !== $confirm) {
            $error = 'Mật khẩu xác nhận không khớp.';
        } elseif (UserModel::emailExists($email)) {
            $error = 'Email này đã được đăng ký.';
        } else {
            $user_id = UserModel::create([
                'full_name' => $full_name,
                'email'     => $email,
                'phone'     => $phone,
                'password'  => password_hash($password, PASSWORD_BCRYPT),
                'role'      => 'customer',
            ]);
            CustomerModel::create($user_id, $type, $company);
            $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
        }
    }
    require_once 'app/views/auth/register.php';
}