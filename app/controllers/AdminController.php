<?php
requireRole('admin');

$stats = [
    'users'    => UserModel::count(),
    'orders'   => OrderModel::countByStatuses(['pending','approved','assigned','picked_up','in_transit','delivered','failed']),
    'vehicles' => VehicleModel::count(),
    'invoices' => InvoiceModel::countUnpaid(),
];

$db = getDB();

// Thống kê đơn hàng theo trạng thái
$order_by_status = $db->query("
    SELECT status, COUNT(*) as total
    FROM orders
    GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

// Doanh thu 7 ngày gần nhất
$revenue_7days = $db->query("
    SELECT DATE(confirmed_at) as date,
           SUM(total_amount) as revenue,
           COUNT(*) as count
    FROM invoices
    WHERE payment_status='paid'
      AND confirmed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(confirmed_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

// Thống kê phương tiện theo trạng thái
$vehicle_by_status = $db->query("
    SELECT status, COUNT(*) as total FROM vehicles GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

// Top tài xế theo số đơn đã giao
$top_drivers = $db->query("
    SELECT u.full_name,
           COUNT(o.id) as total_orders,
           SUM(i.total_amount) as total_revenue
    FROM users u
    JOIN order_assignments oa ON oa.driver_id = u.id
    JOIN orders o ON o.id = oa.order_id AND o.status = 'delivered'
    LEFT JOIN invoices i ON i.order_id = o.id AND i.payment_status = 'paid'
    WHERE u.role = 'driver'
    GROUP BY u.id
    ORDER BY total_orders DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Đơn hàng 7 ngày gần nhất
$orders_7days = $db->query("
    SELECT DATE(created_at) as date, COUNT(*) as total
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

$db->close();

require_once 'app/views/admin/dashboard.php';