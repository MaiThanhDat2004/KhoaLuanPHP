<?php
requireRole('admin');

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    VehicleTypeModel::updatePricing(
        $_POST['id']         ?? [],
        $_POST['base_fee']   ?? [],
        $_POST['fee_per_km'] ?? []
    );
    $msg = 'Cập nhật bảng giá thành công!';
}

$types = VehicleTypeModel::getAllSimple();

require_once 'app/views/admin/pricing.php';