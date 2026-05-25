<?php
// ── GPS Update Endpoint ──────────────────────────────────────
// Nhận tọa độ GPS từ tài xế qua AJAX POST
// Lưu vào driver_locations (vị trí hiện tại) + driver_location_logs (lịch sử)

header('Content-Type: application/json');

requireLogin();
if (!hasRole('driver')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$input    = json_decode(file_get_contents('php://input'), true);
$lat      = isset($input['lat'])      ? (float)$input['lat']      : null;
$lng      = isset($input['lng'])      ? (float)$input['lng']      : null;
$accuracy = isset($input['accuracy']) ? (float)$input['accuracy'] : null;

if (!$lat || !$lng || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Tọa độ không hợp lệ']);
    exit;
}

$driver_id = (int)$_SESSION['user_id'];
$db        = getDB();

// 1. Cập nhật vị trí hiện tại (UPSERT)
$stmt = $db->prepare("
    INSERT INTO driver_locations (driver_id, lat, lng, accuracy)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        lat = VALUES(lat),
        lng = VALUES(lng),
        accuracy = VALUES(accuracy),
        updated_at = current_timestamp()
");
$stmt->bind_param('iddd', $driver_id, $lat, $lng, $accuracy);
$stmt->execute();
$stmt->close();

// 2. Lấy đơn hàng đang thực hiện (để ghi vào log)
$stmt = $db->prepare("
    SELECT o.id FROM orders o
    JOIN order_assignments oa ON o.id = oa.order_id
    WHERE oa.driver_id = ?
      AND o.status IN ('picked_up', 'in_transit')
    ORDER BY o.updated_at DESC
    LIMIT 1
");
$stmt->bind_param('i', $driver_id);
$stmt->execute();
$row      = $stmt->get_result()->fetch_assoc();
$order_id = $row ? (int)$row['id'] : null;
$stmt->close();

// 3. Ghi lịch sử vị trí
// Chỉ ghi log nếu đang thực hiện đơn HOẶC cách vị trí trước >50m (tránh spam)
$should_log = false;

if ($order_id) {
    $should_log = true;
} else {
    // Kiểm tra khoảng cách với log gần nhất
    $stmt = $db->prepare("
        SELECT lat, lng FROM driver_location_logs
        WHERE driver_id = ?
        ORDER BY created_at DESC
        LIMIT 1
    ");
    $stmt->bind_param('i', $driver_id);
    $stmt->execute();
    $last = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$last) {
        $should_log = true;
    } else {
        // Tính khoảng cách Haversine
        $R    = 6371000; // mét
        $dLat = ((float)$last['lat'] - $lat) * M_PI / 180;
        $dLng = ((float)$last['lng'] - $lng) * M_PI / 180;
        $a    = sin($dLat/2)*sin($dLat/2)
              + cos($lat*M_PI/180)*cos((float)$last['lat']*M_PI/180)
              * sin($dLng/2)*sin($dLng/2);
        $dist = $R * 2 * atan2(sqrt($a), sqrt(1-$a));
        $should_log = ($dist > 50); // Chỉ log nếu di chuyển >50m
    }
}

if ($should_log) {
    $stmt = $db->prepare("
        INSERT INTO driver_location_logs (driver_id, order_id, lat, lng, accuracy)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('iiddd', $driver_id, $order_id, $lat, $lng, $accuracy);
    $stmt->execute();
    $stmt->close();
}

$db->close();

echo json_encode([
    'ok'       => true,
    'lat'      => $lat,
    'lng'      => $lng,
    'order_id' => $order_id,
    'logged'   => $should_log,
]);