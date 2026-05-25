<?php
require_once 'config/app.php';
require_once 'config/db.php';

$password = '123456';
$hash = password_hash($password, PASSWORD_BCRYPT);

$db = getDB();
$db->query("UPDATE users SET password = '$hash'");
echo 'Cập nhật mật khẩu thành công! Hash: ' . $hash;
$db->close();