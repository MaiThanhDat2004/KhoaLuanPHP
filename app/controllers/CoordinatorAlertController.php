<?php
requireRole('coordinator');

$db = getDB();

// ── 1. KIỂM TRA QUÁ TẢI ─────────────────────────────────────
// Lấy tất cả xe đang in_use, tính tổng KL đơn đang giao
$overload_vehicles = $db->query("SELECT v.id, v.license_plate,
    vt.name as type_name, vt.max_weight,
    SUM(o.cargo_weight) as total_weight,
    COUNT(o.id) as order_count,
    u.full_name as driver_name
    FROM vehicles v
    JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
    JOIN order_assignments oa ON oa.vehicle_id=v.id
    JOIN orders o ON oa.order_id=o.id AND o.status IN ('assigned','picked_up','in_transit')
    JOIN users u ON oa.driver_id=u.id
    WHERE v.status='in_use'
    GROUP BY v.id
    HAVING total_weight > max_weight")->fetch_all(MYSQLI_ASSOC);

// Tất cả xe đang chạy (kể cả không quá tải)
$active_vehicles = $db->query("SELECT v.id, v.license_plate,
    vt.name as type_name, vt.max_weight,
    SUM(o.cargo_weight) as total_weight,
    COUNT(o.id) as order_count,
    u.full_name as driver_name
    FROM vehicles v
    JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
    JOIN order_assignments oa ON oa.vehicle_id=v.id
    JOIN orders o ON oa.order_id=o.id AND o.status IN ('assigned','picked_up','in_transit')
    JOIN users u ON oa.driver_id=u.id
    WHERE v.status='in_use'
    GROUP BY v.id")->fetch_all(MYSQLI_ASSOC);

// ── 2. ĐƠN HÀNG CHƯA GIAO NHƯNG CHỜ QUÁ LÂU ───────────────
$late_orders = $db->query("SELECT o.id, o.cargo_name, o.created_at, o.status,
    u.full_name as customer_name,
    dr.full_name as driver_name, dr.phone as driver_phone,
    lp.address as pickup_address,
    ld.address as delivery_address,
    TIMESTAMPDIFF(MINUTE, o.created_at, NOW()) as wait_minutes
    FROM orders o
    JOIN customers c ON o.customer_id=c.id
    JOIN users u ON c.user_id=u.id
    JOIN locations lp ON o.pickup_location_id=lp.id
    JOIN locations ld ON o.delivery_location_id=ld.id
    LEFT JOIN order_assignments oa ON o.id=oa.order_id
    LEFT JOIN users dr ON oa.driver_id=dr.id
    WHERE o.status NOT IN ('delivered','failed','rejected')
    AND TIMESTAMPDIFF(MINUTE, o.created_at, NOW()) > 60
    ORDER BY wait_minutes DESC")->fetch_all(MYSQLI_ASSOC);

// ── 3. TÀI XẾ CÓ QUÁ NHIỀU ĐƠN ─────────────────────────────
$busy_drivers = $db->query("SELECT u.id, u.full_name, u.phone,
    COUNT(o.id) as active_orders,
    SUM(o.cargo_weight) as total_weight
    FROM users u
    JOIN order_assignments oa ON oa.driver_id=u.id
    JOIN orders o ON oa.order_id=o.id AND o.status IN ('assigned','picked_up','in_transit')
    WHERE u.role='driver'
    GROUP BY u.id
    HAVING active_orders >= 2
    ORDER BY active_orders DESC")->fetch_all(MYSQLI_ASSOC);

// ── 4. ĐƠN CHỜ DUYỆT QUÁ LÂU (> 30 phút) ──────────────────
$pending_late = $db->query("SELECT o.id, o.cargo_name,
    u.full_name as customer_name,
    TIMESTAMPDIFF(MINUTE, o.created_at, NOW()) as wait_minutes
    FROM orders o
    JOIN customers c ON o.customer_id=c.id
    JOIN users u ON c.user_id=u.id
    WHERE o.status='pending'
    AND TIMESTAMPDIFF(MINUTE, o.created_at, NOW()) > 30
    ORDER BY wait_minutes DESC")->fetch_all(MYSQLI_ASSOC);

$db->close();

// Tổng số cảnh báo
$total_alerts = count($overload_vehicles) + count($late_orders) + count($busy_drivers) + count($pending_late);

require_once 'app/views/coordinator/alerts.php';