<?php
requireRole('admin');

$action = $_GET['action'] ?? 'list';
$msg    = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act        = $_POST['act'] ?? '';
    $name       = trim($_POST['name'] ?? '');
    $max_weight = (float)($_POST['max_weight'] ?? 0);
    $base_fee   = (float)($_POST['base_fee'] ?? 0);
    $fee_per_km = (float)($_POST['fee_per_km'] ?? 0);
    $desc       = trim($_POST['description'] ?? '');

    if ($act === 'create') {
        if (empty($name) || !$max_weight || !$base_fee || !$fee_per_km) {
            $error  = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
            $action = 'create';
        } else {
            VehicleTypeModel::create(compact('name','max_weight','base_fee','fee_per_km','desc') + ['description'=>$desc]);
            $msg    = 'Thêm loại phương tiện thành công!';
            $action = 'list';
        }
    }

    if ($act === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        if (empty($name) || !$max_weight || !$base_fee || !$fee_per_km) {
            $error  = 'Vui lòng nhập đầy đủ thông tin.';
            $action = 'edit';
        } else {
            VehicleTypeModel::update($id, ['name'=>$name,'max_weight'=>$max_weight,'base_fee'=>$base_fee,'fee_per_km'=>$fee_per_km,'description'=>$desc]);
            $msg    = 'Cập nhật thành công!';
            $action = 'list';
        }
    }

    if ($act === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (!VehicleTypeModel::delete($id)) {
            $error = 'Không thể xóa loại xe đang có phương tiện sử dụng.';
        } else {
            $msg = 'Đã xóa loại phương tiện.';
        }
        $action = 'list';
    }
}

$edit_type = null;
if ($action === 'edit') {
    $id        = (int)($_GET['id'] ?? 0);
    $edit_type = VehicleTypeModel::getById($id);
    if (!$edit_type) $action = 'list';
}

$types = VehicleTypeModel::getAll();

require_once 'app/views/admin/vehicle_types.php';