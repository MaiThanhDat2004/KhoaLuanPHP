<?php
define('BASE_URL', 'http://localhost/freight_management');
define('APP_NAME', 'Freight Management');

// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hàm redirect tiện dụng
function redirect($path) {
    header('Location: ' . BASE_URL . '/' . $path);
    exit;
}

// Kiểm tra đã đăng nhập chưa
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Kiểm tra vai trò
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Bắt buộc đăng nhập — dùng ở đầu mỗi trang cần auth
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('index.php?page=login');
    }
}

// Bắt buộc đúng vai trò
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        redirect('index.php?page=unauthorized');
    }
}