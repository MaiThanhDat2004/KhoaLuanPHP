<?php
requireLogin();

// Redirect mỗi role về dashboard tương ứng
switch ($_SESSION['role']) {
    case 'admin':
        redirect('index.php?page=admin_dashboard');
        break;
    case 'coordinator':
        redirect('index.php?page=coordinator_dashboard');
        break;
    case 'driver':
        redirect('index.php?page=driver_dashboard');
        break;
    case 'accountant':
        redirect('index.php?page=accountant_dashboard');
        break;
    case 'customer':
        redirect('index.php?page=customer_dashboard');
        break;
    default:
        session_destroy();
        redirect('index.php?page=login');
}