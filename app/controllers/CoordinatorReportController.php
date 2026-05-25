<?php
requireRole('coordinator');

$db     = getDB();
$period = $_GET['period'] ?? '7'; // 7, 30, 90 ngày

// ── TỔNG QUAN ────────────────────────────────────────────────
$summary = [
    'total_orders'     => $db->query("SELECT COUNT(*) c FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)")->fetch_assoc()['c'],
    'delivered'        => $db->query("SELECT COUNT(*) c FROM orders WHERE status='delivered' AND updated_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)")->fetch_assoc()['c'],
    'failed'           => $db->query("SELECT COUNT(*) c FROM orders WHERE status='failed' AND updated_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)")->fetch_assoc()['c'],
    'total_revenue'    => $db->query("SELECT COALESCE(SUM(total_amount),0) s FROM invoices WHERE payment_status='paid' AND confirmed_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)")->fetch_assoc()['s'],
    'pending_revenue'  => $db->query("SELECT COALESCE(SUM(total_amount),0) s FROM invoices WHERE payment_status='unpaid'")->fetch_assoc()['s'],
    'avg_distance'     => $db->query("SELECT COALESCE(AVG(distance_km),0) a FROM orders WHERE status='delivered' AND updated_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)")->fetch_assoc()['a'],
];

// Tỷ lệ giao thành công
$summary['success_rate'] = $summary['total_orders'] > 0
    ? round($summary['delivered'] / $summary['total_orders'] * 100, 1)
    : 0;

// ── ĐƠN HÀNG THEO NGÀY ──────────────────────────────────────
$orders_by_day = $db->query("
    SELECT DATE(created_at) as date,
           COUNT(*) as total,
           SUM(CASE WHEN status='delivered' THEN 1 ELSE 0 END) as delivered,
           SUM(CASE WHEN status='failed' THEN 1 ELSE 0 END) as failed
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

// ── DOANH THU THEO NGÀY ──────────────────────────────────────
$revenue_by_day = $db->query("
    SELECT DATE(confirmed_at) as date,
           SUM(total_amount) as revenue,
           COUNT(*) as count
    FROM invoices
    WHERE payment_status='paid'
      AND confirmed_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    GROUP BY DATE(confirmed_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

// ── HIỆU SUẤT TÀI XẾ ────────────────────────────────────────
$driver_stats = $db->query("
    SELECT u.full_name,
           COUNT(o.id) as total_orders,
           SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) as delivered,
           SUM(CASE WHEN o.status='failed' THEN 1 ELSE 0 END) as failed,
           COALESCE(SUM(o.distance_km),0) as total_km,
           COALESCE(SUM(i.total_amount),0) as total_revenue,
           ROUND(AVG(TIMESTAMPDIFF(MINUTE, o.created_at, o.updated_at)),0) as avg_time_min
    FROM users u
    JOIN order_assignments oa ON oa.driver_id = u.id
    JOIN orders o ON o.id = oa.order_id
      AND o.status IN ('delivered','failed')
      AND o.updated_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    LEFT JOIN invoices i ON i.order_id = o.id AND i.payment_status='paid'
    WHERE u.role = 'driver'
    GROUP BY u.id
    ORDER BY delivered DESC
")->fetch_all(MYSQLI_ASSOC);

// ── TOP KHÁCH HÀNG ───────────────────────────────────────────
$top_customers = $db->query("
    SELECT u.full_name, u.phone,
           COUNT(o.id) as total_orders,
           COALESCE(SUM(i.total_amount),0) as total_spent,
           SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) as delivered,
           SUM(CASE WHEN o.status IN ('rejected','failed') THEN 1 ELSE 0 END) as cancelled
    FROM customers c
    JOIN users u ON c.user_id = u.id
    JOIN orders o ON o.customer_id = c.id
      AND o.created_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    LEFT JOIN invoices i ON i.order_id = o.id AND i.payment_status='paid'
    GROUP BY c.id
    ORDER BY total_orders DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// ── PHÂN BỐ THEO LOẠI XE ─────────────────────────────────────
$by_vehicle_type = $db->query("
    SELECT vt.name,
           COUNT(o.id) as total,
           COALESCE(SUM(i.total_amount),0) as revenue
    FROM vehicle_types vt
    JOIN orders o ON o.vehicle_type_id = vt.id
      AND o.created_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    LEFT JOIN invoices i ON i.order_id = o.id AND i.payment_status='paid'
    GROUP BY vt.id
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);

// ── SỰ CỐ THEO LOẠI ──────────────────────────────────────────
$incidents_by_type = $db->query("
    SELECT type, COUNT(*) as total
    FROM incidents
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    GROUP BY type
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);

$db->close();

// Fill đủ ngày cho chart
$day_labels = []; $day_total = []; $day_delivered = []; $day_failed = [];
$rev_labels  = []; $rev_data   = [];
$day_map = []; $rev_map = [];
foreach ($orders_by_day  as $r) $day_map[$r['date']] = $r;
foreach ($revenue_by_day as $r) $rev_map[$r['date']] = $r;

for ($i = (int)$period - 1; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $day_labels[]   = date('d/m', strtotime($d));
    $day_total[]    = (int)($day_map[$d]['total']     ?? 0);
    $day_delivered[]= (int)($day_map[$d]['delivered'] ?? 0);
    $day_failed[]   = (int)($day_map[$d]['failed']    ?? 0);
    $rev_labels[]   = date('d/m', strtotime($d));
    $rev_data[]     = round(($rev_map[$d]['revenue'] ?? 0) / 1000, 1);
}

require_once 'app/views/coordinator/report.php';