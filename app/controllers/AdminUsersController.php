<?php
requireRole('admin');

$action = $_GET['action'] ?? 'list';
$msg    = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // Thêm user
    if ($act === 'create') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $role      = $_POST['role'] ?? '';
        $password  = $_POST['password'] ?? '';
        $valid_roles = ['admin','coordinator','driver','accountant','customer'];

        if (empty($full_name) || empty($email) || empty($password) || !in_array($role, $valid_roles)) {
            $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
            $action = 'create';
        } elseif (strlen($password) < 6) {
            $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
            $action = 'create';
        } elseif (UserModel::emailExists($email)) {
            $error = 'Email này đã tồn tại.';
            $action = 'create';
        } else {
            $user_id = UserModel::create([
                'full_name' => $full_name,
                'email'     => $email,
                'phone'     => $phone,
                'password'  => password_hash($password, PASSWORD_BCRYPT),
                'role'      => $role,
            ]);
            if ($role === 'customer') {
                CustomerModel::create($user_id);
            }
            $msg    = 'Tạo tài khoản thành công!';
            $action = 'list';
        }
    }

    // Cập nhật user
    if ($act === 'update') {
        $id        = (int)($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $role      = $_POST['role'] ?? '';
        $status    = $_POST['status'] ?? 'active';
        $password  = $_POST['password'] ?? '';

        if (empty($full_name) || empty($role)) {
            $error  = 'Vui lòng nhập đầy đủ thông tin.';
            $action = 'edit';
        } else {
            $data = compact('full_name','phone','role','status');
            if ($password) $data['password'] = password_hash($password, PASSWORD_BCRYPT);
            UserModel::update($id, $data);
            $msg    = 'Cập nhật tài khoản thành công!';
            $action = 'list';
        }
    }

    // Khóa / mở tài khoản
    if ($act === 'toggle_status') {
        $id         = (int)($_POST['id'] ?? 0);
        $new_status = $_POST['new_status'] ?? 'active';
        UserModel::updateStatus($id, $new_status);
        $msg    = $new_status === 'locked' ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.';
        $action = 'list';
    }
}

// Lấy user để edit
$edit_user = null;
if ($action === 'edit') {
    $id        = (int)($_GET['id'] ?? 0);
    $edit_user = UserModel::getById($id);
    if (!$edit_user) $action = 'list';
}

// Danh sách users
$search      = trim($_GET['search'] ?? '');
$filter_role = $_GET['role'] ?? '';
$users       = UserModel::getAll($search, $filter_role);

require_once 'app/views/admin/users.php';