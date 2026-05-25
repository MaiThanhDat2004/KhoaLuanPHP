<?php
requireRole('coordinator');

$msg   = '';
$error = '';

// Xử lý phân công từ gợi ý
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'assign_suggest') {
    $order_id   = (int)($_POST['order_id'] ?? 0);
    $driver_id  = (int)($_POST['driver_id'] ?? 0);
    $vehicle_id = (int)($_POST['vehicle_id'] ?? 0);

    if ($order_id && $driver_id && $vehicle_id) {
        $db = getDB();
        $db->query("DELETE FROM order_assignments WHERE order_id=$order_id");
        $stmt = $db->prepare("INSERT INTO order_assignments (order_id, driver_id, vehicle_id) VALUES (?,?,?)");
        $stmt->bind_param('iii', $order_id, $driver_id, $vehicle_id);
        $stmt->execute(); $stmt->close();
        $db->close();

        OrderModel::updateStatus($order_id, 'assigned');
        VehicleModel::updateStatus($vehicle_id, 'in_use');
        OrderModel::log($order_id, $_SESSION['user_id'], 'assigned', 'Phân công theo gợi ý hệ thống');
        $msg = 'Đã phân công đơn #'.$order_id.' thành công!';
    }
}

// ── LẤY DỮ LIỆU ─────────────────────────────────────────────
$db = getDB();

// Đơn hàng đã duyệt chờ phân công
$approved_orders = $db->query("SELECT o.*,
    u.full_name as customer_name,
    vt.name as vehicle_type_name, vt.max_weight as required_weight, vt.id as required_type_id,
    lp.address as pickup_address, lp.lat as pickup_lat, lp.lng as pickup_lng,
    ld.address as delivery_address, ld.lat as delivery_lat, ld.lng as delivery_lng
    FROM orders o
    JOIN customers c ON o.customer_id=c.id
    JOIN users u ON c.user_id=u.id
    JOIN vehicle_types vt ON o.vehicle_type_id=vt.id
    JOIN locations lp ON o.pickup_location_id=lp.id
    JOIN locations ld ON o.delivery_location_id=ld.id
    WHERE o.status='approved'
    ORDER BY o.created_at ASC")->fetch_all(MYSQLI_ASSOC);

// Tất cả tài xế khả dụng, ưu tiên tài xế ít đơn nhất
$free_drivers = $db->query("SELECT u.id, u.full_name, u.phone,
    COUNT(CASE WHEN o.status IN ('assigned','picked_up','in_transit') THEN 1 END) as active_orders
    FROM users u
    LEFT JOIN order_assignments oa ON oa.driver_id=u.id
    LEFT JOIN orders o ON oa.order_id=o.id AND o.status IN ('assigned','picked_up','in_transit')
    WHERE u.role='driver' AND u.status='active'
    GROUP BY u.id
    ORDER BY active_orders ASC, u.full_name")->fetch_all(MYSQLI_ASSOC);

// Xe available hoặc in_use theo loại
$available_vehicles = $db->query("SELECT v.*, vt.name as type_name, vt.max_weight, vt.id as type_id
    FROM vehicles v JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
    WHERE v.status IN ('available','in_use')")->fetch_all(MYSQLI_ASSOC);

$db->close();

// ── THUẬT TOÁN GỢI Ý ─────────────────────────────────────────
// Với mỗi đơn hàng, gợi ý tài xế + xe phù hợp nhất dựa trên:
// 1. Thời gian chờ (đơn chờ lâu → ưu tiên cao)
// 2. Tài xế ít đơn nhất (không chặn tài xế đang bận)
// 3. Xe vừa đủ tải trọng (không vượt tải, không quá dư)

$suggestions = [];
$now = time();

foreach ($approved_orders as $order) {
    // Thời gian chờ (phút)
    $wait_minutes = round(($now - strtotime($order['created_at'])) / 60);

    // Tìm xe phù hợp với loại xe khách yêu cầu
    $suitable_vehicles = array_filter($available_vehicles, fn($v) =>
        $v['type_id'] == $order['required_type_id'] &&
        $v['max_weight'] >= $order['cargo_weight']
    );

    // Lấy tất cả tài xế (ưu tiên tài xế ít đơn nhất)
    $all_drivers = $free_drivers; // đã sort theo active_orders ASC

    if (empty($all_drivers) || empty($suitable_vehicles)) {
        $suggestions[] = [
            'order'      => $order,
            'wait'       => $wait_minutes,
            'suggestion' => null,
            'reason'     => empty($all_drivers) ? 'Không có tài xế khả dụng' : 'Không có xe phù hợp',
        ];
        continue;
    }

    // Chọn xe phù hợp nhất (tải trọng vừa đủ, không quá lớn)
    usort($suitable_vehicles, fn($a,$b) => $a['max_weight'] - $b['max_weight']);
    $best_vehicle = array_values($suitable_vehicles)[0];

    // Chọn tài xế ít đơn nhất (đã sort sẵn)
    $best_driver = $all_drivers[0];
    $driver_load = $best_driver['active_orders'] > 0
        ? " · Tài xế đang có {$best_driver['active_orders']} đơn"
        : " · Tài xế rảnh";

    // Tính điểm ưu tiên (chờ lâu hơn = ưu tiên cao hơn)
    $priority_score = $wait_minutes;

    // Xây dựng lý do gợi ý rõ ràng
    $urgency = $wait_minutes > 60 ? '⚠️ Khẩn · ' : ($wait_minutes > 30 ? '⏰ · ' : '');
    $reason  = $urgency . "Chờ {$wait_minutes} phút · Xe {$best_vehicle['type_name']} (≤" . number_format($best_vehicle['max_weight']) . "kg)" . $driver_load;

    $suggestions[] = [
        'order'          => $order,
        'wait'           => $wait_minutes,
        'driver'         => $best_driver,
        'vehicle'        => $best_vehicle,
        'priority_score' => $priority_score,
        'suggestion'     => true,
        'reason'         => $reason,
    ];
}

// Sắp xếp theo độ ưu tiên (chờ lâu nhất lên đầu)
usort($suggestions, fn($a,$b) => ($b['wait'] ?? 0) - ($a['wait'] ?? 0));

require_once 'app/views/coordinator/suggest.php';