<?php
requireRole('admin');

$action = $_GET['action'] ?? 'list';
$msg    = '';
$error  = '';

// Lấy danh sách loại xe cho form
$db            = getDB();
$vehicle_types = $db->query("SELECT * FROM vehicle_types ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$db->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    if ($act === 'create') {
        $license_plate   = strtoupper(trim($_POST['license_plate'] ?? ''));
        $vehicle_type_id = (int)($_POST['vehicle_type_id'] ?? 0);
        $model           = trim($_POST['model'] ?? '');

        if (empty($license_plate) || !$vehicle_type_id) {
            $error  = 'Vui lòng nhập biển số và chọn loại phương tiện.';
            $action = 'create';
        } elseif (VehicleModel::plateExists($license_plate)) {
            $error  = 'Biển số xe này đã tồn tại.';
            $action = 'create';
        } else {
            VehicleModel::create([
                'vehicle_type_id' => $vehicle_type_id,
                'license_plate'   => $license_plate,
                'model'           => $model,
            ]);
            $msg    = 'Thêm phương tiện thành công!';
            $action = 'list';
        }
    }

    if ($act === 'update') {
        $id              = (int)($_POST['id'] ?? 0);
        $vehicle_type_id = (int)($_POST['vehicle_type_id'] ?? 0);
        $model           = trim($_POST['model'] ?? '');
        $status          = $_POST['status'] ?? 'available';
        VehicleModel::update($id, compact('vehicle_type_id','model','status'));
        $msg    = 'Cập nhật phương tiện thành công!';
        $action = 'list';
    }

    if ($act === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (!VehicleModel::delete($id)) {
            $error = 'Không thể xóa xe đang được phân công vận chuyển.';
        } else {
            $msg = 'Đã xóa phương tiện.';
        }
        $action = 'list';
    }
}

$edit_vehicle = null;
if ($action === 'edit') {
    $id           = (int)($_GET['id'] ?? 0);
    $edit_vehicle = VehicleModel::getById($id);
    if (!$edit_vehicle) $action = 'list';
}

$search        = trim($_GET['search'] ?? '');
$filter_status = $_GET['status'] ?? '';
$vehicles      = VehicleModel::getAll($search, $filter_status);

require_once 'app/views/admin/vehicles.php';