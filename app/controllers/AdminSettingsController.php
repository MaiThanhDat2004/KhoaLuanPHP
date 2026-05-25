<?php
requireRole('admin');

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowed = ['company_name','company_address','company_phone','company_email','company_tax','currency'];
    $data    = [];
    foreach ($allowed as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    SettingModel::updateMany($data);
    $msg = 'Lưu cấu hình thành công!';
}

$cfg = SettingModel::getAll();

require_once 'app/views/admin/settings.php';