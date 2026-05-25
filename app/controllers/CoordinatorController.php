<?php
requireRole('coordinator');

$action = $_GET['action'] ?? 'dashboard';
$msg    = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    if ($act === 'approve') {
        $oid = (int)($_POST['order_id'] ?? 0);
        OrderModel::updateStatus($oid, 'approved');
        OrderModel::log($oid, $_SESSION['user_id'], 'approved', 'Đơn được duyệt bởi điều phối viên');
        $msg    = 'Đã duyệt đơn #' . $oid;
        $action = 'orders';
    }

    if ($act === 'reject') {
        $oid    = (int)($_POST['order_id'] ?? 0);
        $reason = trim($_POST['reject_reason'] ?? '');
        OrderModel::updateStatus($oid, 'rejected', $reason);
        OrderModel::log($oid, $_SESSION['user_id'], 'rejected', 'Đơn bị từ chối: ' . $reason);
        $msg    = 'Đã từ chối đơn #' . $oid;
        $action = 'orders';
    }

    if ($act === 'assign') {
        $oid        = (int)($_POST['order_id'] ?? 0);
        $driver_id  = (int)($_POST['driver_id'] ?? 0);
        $vehicle_id = (int)($_POST['vehicle_id'] ?? 0);
        $note       = trim($_POST['note'] ?? '');

        if (!$driver_id || !$vehicle_id) {
            $error = 'Vui lòng chọn tài xế và phương tiện.';
        } else {
            $db = getDB();

            $stmt = $db->prepare("
                SELECT COUNT(*) c
                FROM orders o
                JOIN order_assignments oa ON o.id = oa.order_id
                WHERE oa.driver_id = ?
                  AND o.status IN ('assigned','picked_up','in_transit')
            ");
            $stmt->bind_param('i', $driver_id);
            $stmt->execute();
            $active_count = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
            $stmt->close();

            $stmt = $db->prepare("SELECT status FROM vehicles WHERE id = ?");
            $stmt->bind_param('i', $vehicle_id);
            $stmt->execute();
            $veh = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$veh || !in_array($veh['status'], ['available', 'in_use'], true)) {
                $error = 'Phương tiện này không thể sử dụng!';
            } else {
                $stmt = $db->prepare("DELETE FROM order_assignments WHERE order_id = ?");
                $stmt->bind_param('i', $oid);
                $stmt->execute();
                $stmt->close();

                $stmt = $db->prepare("
                    INSERT INTO order_assignments (order_id, driver_id, vehicle_id, note)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->bind_param('iiis', $oid, $driver_id, $vehicle_id, $note);
                $stmt->execute();
                $stmt->close();

                OrderModel::updateStatus($oid, 'assigned');
                VehicleModel::updateStatus($vehicle_id, 'in_use');
                OrderModel::log($oid, $_SESSION['user_id'], 'assigned', 'Phân công tài xế và phương tiện');
                notifyDriverNewOrder($driver_id, $oid, $note);

                $warn = $active_count > 0 ? " (Tài xế đang có $active_count đơn khác)" : '';
                $msg  = 'Phân công thành công cho đơn #' . $oid . $warn;
            }

            $db->close();
        }

        $action     = 'order_detail';
        $_GET['id'] = $oid;
    }

    if ($act === 'report_incident') {
        $oid  = (int)($_POST['order_id'] ?? 0);
        $type = $_POST['incident_type'] ?? 'other';
        $desc = trim($_POST['description'] ?? '');

        $db = getDB();
        $stmt = $db->prepare("
            INSERT INTO incidents (order_id, reported_by, type, description)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param('iiss', $oid, $_SESSION['user_id'], $type, $desc);
        $stmt->execute();
        $stmt->close();
        $db->close();

        if (in_array($type, ['delivery_failed', 'customer_absent'], true)) {
            OrderModel::updateStatus($oid, 'failed');
            OrderModel::log($oid, $_SESSION['user_id'], 'failed', $desc);
        }

        $msg        = 'Đã ghi nhận sự cố cho đơn #' . $oid;
        $action     = 'order_detail';
        $_GET['id'] = $oid;
    }

    if ($act === 'restrict_customer') {
        $cid    = (int)($_POST['customer_id'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        CustomerModel::restrict($cid, $reason);
        $msg    = 'Đã hạn chế khách hàng.';
        $action = 'orders';
    }

    // Lưu phương án lộ trình tối ưu cho tài xế
    if ($act === 'save_route_plan') {
        $driver_id  = (int)($_POST['driver_id'] ?? 0);
        $plan_type  = $_POST['plan_type'] ?? 'A';
        $order_ids  = $_POST['order_ids'] ?? [];
        $note       = trim($_POST['note'] ?? '');
        $plan_label = ['A'=>'Tối ưu khoảng cách','B'=>'Tối ưu chi phí/lợi nhuận','C'=>'Tối ưu thời gian'][$plan_type] ?? 'Tối ưu khoảng cách';

        if ($driver_id && !empty($order_ids)) {
            $db = getDB();

            // Hủy kế hoạch cũ
            $stmt = $db->prepare("UPDATE driver_route_plans SET is_active=0 WHERE driver_id=? AND is_active=1");
            $stmt->bind_param('i', $driver_id);
            $stmt->execute(); $stmt->close();

            // Lưu kế hoạch mới
            $route_json = json_encode(array_map('intval', $order_ids));
            $stmt = $db->prepare("INSERT INTO driver_route_plans (driver_id, created_by, plan_type, route_order, note) VALUES (?,?,?,?,?)");
            $stmt->bind_param('iisss', $driver_id, $_SESSION['user_id'], $plan_type, $route_json, $note);
            $stmt->execute(); $stmt->close();

            // Gửi thông báo cho tài xế
            $title   = "Lộ trình mới được cập nhật";
            $message = "Điều phối viên đã chọn phương án {$plan_type} ({$plan_label}) cho bạn. Có " . count($order_ids) . " điểm giao hàng.";
            $stmt = $db->prepare("INSERT INTO driver_notifications (driver_id, type, title, message) VALUES (?,?,?,?)");
            $type_notif = 'route_plan';
            $stmt->bind_param('isss', $driver_id, $type_notif, $title, $message);
            $stmt->execute(); $stmt->close();

            $db->close();
            $msg    = "Đã lưu phương án {$plan_type} và thông báo cho tài xế!";
        } else {
            $error = 'Thiếu thông tin tài xế hoặc đơn hàng.';
        }
        $action = 'suggest_route';
        $_GET['tab']       = 'compare';
        $_GET['driver_id'] = $driver_id;
    }

    // Gửi thông báo khi phân công đơn mới
    if ($act === 'assign') {
        // Thông báo được gửi sau khi phân công thành công (xử lý ở dưới)
    }
}

// Hàm gửi thông báo phân công (gọi sau khi assign thành công)
function notifyDriverNewOrder($driver_id, $order_id, $note = '') {
    $db    = getDB();
    $title = "Bạn có đơn hàng mới #" . $order_id;
    $msg   = "Đơn #" . $order_id . " vừa được phân công cho bạn." . ($note ? " Ghi chú: $note" : '');
    $type  = 'new_order';
    $stmt  = $db->prepare("INSERT INTO driver_notifications (driver_id, type, title, message, order_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param('isssi', $driver_id, $type, $title, $msg, $order_id);
    $stmt->execute(); $stmt->close();
    $db->close();
}

$stats = [
    'pending'   => OrderModel::countByStatus('pending'),
    'approved'  => OrderModel::countByStatus('approved'),
    'transit'   => OrderModel::countByStatuses(['assigned', 'picked_up', 'in_transit']),
    'delivered' => OrderModel::countByStatus('delivered'),
];

$drivers            = UserModel::getDrivers();
$vehicles_available = [];

// Lấy vị trí GPS tài xế cho bản đồ tổng quan
$drivers_with_location = [];
if ($action === 'map') {
    $drivers_with_location = UserModel::getDriversWithLocation();
}

$filter_status = $_GET['status'] ?? '';
$search        = trim($_GET['search'] ?? '');
$where         = '';
$params        = [];
$types         = '';

if ($filter_status) {
    $where    = "o.status = ?";
    $params[] = $filter_status;
    $types    = 's';
}
if ($search) {
    $like   = "%$search%";
    $where  = ($where ? "($where) AND " : '') . "(u.full_name LIKE ? OR lp.address LIKE ? OR ld.address LIKE ? OR o.cargo_name LIKE ?)";
    $params = array_merge($params, [$like, $like, $like, $like]);
    $types .= 'ssss';
}

$orders = OrderModel::getAll($where, $params, $types);

$order_detail = null;
$incidents    = [];
$status_logs  = [];

if (in_array($action, ['order_detail', 'assign'], true)) {
    $oid          = (int)($_GET['id'] ?? 0);
    $order_detail = OrderModel::getById($oid);

    if ($order_detail) {
        $db = getDB();

        $stmt = $db->prepare("SELECT * FROM incidents WHERE order_id = ? ORDER BY created_at DESC");
        $stmt->bind_param('i', $oid);
        $stmt->execute();
        $incidents = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $db->close();

        $status_logs = OrderModel::getLogs($oid);
        $vehicles_available = VehicleModel::getAvailableByType($order_detail['vehicle_type_id']);
    }
}

$route_suggestion      = [];
$route_a               = [];
$route_b               = [];
$route_by_mode         = [];     // distance|time|cost => danh sách đơn theo thứ tự đã tối ưu
$metrics_by_mode       = [];     // distance|time|cost => mảng metric (km, time, cost, revenue, profit)
$metrics_current       = null;   // metric của mode user đang chọn
$route_settings        = null;   // hằng số tốc độ / chi phí / dừng
$dist_a                = 0.0;
$dist_b                = 0.0;
$saved_km              = 0.0;
$total_fee_a           = 0.0;
$total_fee_b           = 0.0;
$recommendation        = '';
$recommendation_reason = '';
$route_start           = null;
$optimize_by           = $_GET['optimize_by'] ?? 'distance';
if (!in_array($optimize_by, ['distance','time','cost'], true)) $optimize_by = 'distance';

if ($action === 'suggest_route') {
    $driver_id = (int)($_GET['driver_id'] ?? 0);

    if ($driver_id) {
        $db = getDB();

        $stmt = $db->prepare("
            SELECT
                o.id,
                o.cargo_name,
                o.estimated_fee,
                o.created_at,
                lp.lat AS pickup_lat,
                lp.lng AS pickup_lng,
                lp.address AS pickup_address,
                ld.lat AS delivery_lat,
                ld.lng AS delivery_lng,
                ld.address AS delivery_address
            FROM orders o
            JOIN order_assignments oa ON o.id = oa.order_id
            JOIN locations lp ON o.pickup_location_id = lp.id
            JOIN locations ld ON o.delivery_location_id = ld.id
            WHERE oa.driver_id = ?
              AND o.status IN ('assigned','picked_up','in_transit')
        ");
        $stmt->bind_param('i', $driver_id);
        $stmt->execute();
        $assigned_orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        // KHÔNG đóng $db ở đây vì còn dùng tiếp bên dưới

        // Lấy vị trí thực tế của tài xế từ driver_locations
        // Ưu tiên: GPS thực tế > pickup đơn in_transit > pickup đơn picked_up > pickup đơn assigned sớm nhất
        // Thử lấy GPS thực tế trước (chỉ dùng nếu cập nhật trong 10 phút gần đây)
        $stmt = $db->prepare("
            SELECT lat AS start_lat, lng AS start_lng, 'GPS thực tế' AS start_label, 0 AS priority
            FROM driver_locations
            WHERE driver_id = ?
              AND updated_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)

            UNION ALL

            SELECT lp.lat, lp.lng,
                   CONCAT('Điểm nhận: ', LEFT(lp.address, 60)) AS start_label,
                   CASE o.status
                       WHEN 'in_transit' THEN 1
                       WHEN 'picked_up'  THEN 2
                       WHEN 'assigned'   THEN 3
                       ELSE 4
                   END AS priority
            FROM orders o
            JOIN order_assignments oa ON o.id = oa.order_id
            JOIN locations lp ON lp.id = o.pickup_location_id
            WHERE oa.driver_id = ?
              AND o.status IN ('assigned','picked_up','in_transit')

            ORDER BY priority ASC
            LIMIT 1
        ");
        $stmt->bind_param('ii', $driver_id, $driver_id);
        $stmt->execute();
        $start_row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $db->close(); // Đóng sau khi đã lấy xong cả assigned_orders và route_start

        $route_start = $start_row ? [
            'lat'   => (float)$start_row['start_lat'],
            'lng'   => (float)$start_row['start_lng'],
            'label' => $start_row['start_label'],
        ] : null;

        $route_settings = getRouteSettings();

        // Dựng 3 phương án (distance / time / cost) song song
        if (count($assigned_orders) > 1) {
            $route_by_mode = [
                'distance' => buildDistanceOptimalRoute($assigned_orders, $route_start),
                'time'     => buildTimeOptimalRoute($assigned_orders, $route_start, $route_settings['avg_speed_kmh']),
                'cost'     => buildCostOptimalRoute($assigned_orders, $route_start, $route_settings['cost_per_km']),
            ];
        } else {
            $route_by_mode = [
                'distance' => $assigned_orders,
                'time'     => $assigned_orders,
                'cost'     => $assigned_orders,
            ];
        }

        // Tính metric cho từng phương án
        foreach ($route_by_mode as $mode => $r) {
            $metrics_by_mode[$mode] = calculateRouteMetrics($r, $route_start, $route_settings);
        }

        $route_suggestion = $route_by_mode[$optimize_by];
        $metrics_current  = $metrics_by_mode[$optimize_by];

        // Backwards-compat cho phần view "Gửi phương án" hiện tại (A=distance, B=cost)
        $route_a     = $route_by_mode['distance'];
        $route_b     = $route_by_mode['cost'];
        $dist_a      = $metrics_by_mode['distance']['distance_km'];
        $dist_b      = $metrics_by_mode['cost']['distance_km'];
        $saved_km    = round(abs($dist_b - $dist_a), 1);
        $total_fee_a = $metrics_by_mode['distance']['revenue_vnd'];
        $total_fee_b = $metrics_by_mode['cost']['revenue_vnd'];

        // Khuyến nghị: chọn mode có lợi nhuận cao nhất (tie-break theo km ngắn hơn)
        if (count($assigned_orders) > 1) {
            $mode_labels = ['distance' => 'Khoảng cách', 'time' => 'Thời gian', 'cost' => 'Chi phí'];
            $best_mode   = 'distance';
            foreach (['time', 'cost'] as $m) {
                $cur = $metrics_by_mode[$best_mode];
                $cmp = $metrics_by_mode[$m];
                if ($cmp['profit_vnd'] > $cur['profit_vnd']
                    || ($cmp['profit_vnd'] === $cur['profit_vnd'] && $cmp['distance_km'] < $cur['distance_km'])) {
                    $best_mode = $m;
                }
            }
            $bm = $metrics_by_mode[$best_mode];
            $recommendation        = $best_mode;
            $recommendation_reason = sprintf(
                'Phương án "%s" cho lợi nhuận cao nhất: %s đ (%.1f km · %d phút · chi phí %s đ)',
                $mode_labels[$best_mode],
                number_format($bm['profit_vnd']),
                $bm['distance_km'],
                $bm['time_min'],
                number_format($bm['cost_vnd'])
            );
        }
    }
}

function haversine($lat1, $lng1, $lat2, $lng2) {
    $R = 6371.0;
    $dLat = ($lat2 - $lat1) * M_PI / 180;
    $dLng = ($lng2 - $lng1) * M_PI / 180;

    $a = sin($dLat / 2) * sin($dLat / 2)
       + cos($lat1 * M_PI / 180)
       * cos($lat2 * M_PI / 180)
       * sin($dLng / 2) * sin($dLng / 2);

    return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
}

// Hằng số tối ưu lộ trình (lấy từ settings nếu có)
function getRouteSettings(): array {
    return [
        'avg_speed_kmh'       => (float)(SettingModel::get('route_avg_speed_kmh') ?: 30),
        'cost_per_km'         => (float)(SettingModel::get('route_cost_per_km') ?: 5000),
        'handle_min_per_stop' => (float)(SettingModel::get('route_handle_min_per_stop') ?: 10),
    ];
}

function calculateRouteDistance(array $route, ?array $start = null): float {
    if (empty($route)) return 0.0;

    $dist = 0.0;

    if ($start) {
        $dist += haversine(
            (float)$start['lat'],
            (float)$start['lng'],
            (float)$route[0]['delivery_lat'],
            (float)$route[0]['delivery_lng']
        );
    }

    for ($i = 0; $i < count($route) - 1; $i++) {
        $dist += haversine(
            (float)$route[$i]['delivery_lat'],
            (float)$route[$i]['delivery_lng'],
            (float)$route[$i + 1]['delivery_lat'],
            (float)$route[$i + 1]['delivery_lng']
        );
    }

    return $dist;
}

// Tổng hợp 4 chỉ số chính: quãng đường, thời gian, chi phí, doanh thu/lợi nhuận
function calculateRouteMetrics(array $route, ?array $start, array $cfg): array {
    $totalKm   = calculateRouteDistance($route, $start);
    $stops     = count($route);
    $speed     = max(1.0, (float)$cfg['avg_speed_kmh']);
    $travelMin = ($totalKm / $speed) * 60.0;
    $handleMin = $stops * (float)$cfg['handle_min_per_stop'];
    $totalMin  = $travelMin + $handleMin;
    $cost      = $totalKm * (float)$cfg['cost_per_km'];
    $revenue   = (float)array_sum(array_column($route, 'estimated_fee'));
    $profit    = $revenue - $cost;

    return [
        'distance_km' => round($totalKm, 1),
        'time_min'    => (int)round($totalMin),
        'travel_min'  => (int)round($travelMin),
        'handle_min'  => (int)round($handleMin),
        'cost_vnd'    => (int)round($cost),
        'revenue_vnd' => (int)round($revenue),
        'profit_vnd'  => (int)round($profit),
        'stops'       => $stops,
    ];
}

// Mode "distance" — Nearest Neighbor: tới điểm giao gần nhất tiếp theo
function buildDistanceOptimalRoute(array $orders, ?array $start = null): array {
    if (count($orders) <= 1) return $orders;

    $remaining = array_values($orders);
    $route = [];

    $currentLat = $start['lat'] ?? (float)$remaining[0]['pickup_lat'];
    $currentLng = $start['lng'] ?? (float)$remaining[0]['pickup_lng'];

    while (!empty($remaining)) {
        $nearestIdx  = 0;
        $nearestDist = PHP_FLOAT_MAX;

        foreach ($remaining as $idx => $o) {
            $dist = haversine(
                (float)$currentLat,
                (float)$currentLng,
                (float)$o['delivery_lat'],
                (float)$o['delivery_lng']
            );

            if ($dist < $nearestDist) {
                $nearestDist = $dist;
                $nearestIdx  = $idx;
            }
        }

        $current = $remaining[$nearestIdx];
        $route[] = $current;
        $currentLat = (float)$current['delivery_lat'];
        $currentLng = (float)$current['delivery_lng'];
        array_splice($remaining, $nearestIdx, 1);
    }

    return $route;
}

// Mode "time" — giảm thiểu tổng thời gian hoàn tất (đơn chờ lâu + đi nhanh tới được ưu tiên).
// Score = wait_minutes − travel_minutes (cùng đơn vị phút), chọn cao nhất mỗi vòng.
function buildTimeOptimalRoute(array $orders, ?array $start, float $speedKmh): array {
    if (count($orders) <= 1) return $orders;

    $remaining  = array_values($orders);
    $route      = [];
    $currentLat = $start['lat'] ?? (float)$remaining[0]['pickup_lat'];
    $currentLng = $start['lng'] ?? (float)$remaining[0]['pickup_lng'];
    $now        = time();
    $minPerKm   = ($speedKmh > 0) ? (60.0 / $speedKmh) : 2.0;

    while (!empty($remaining)) {
        usort($remaining, function($a, $b) use ($currentLat, $currentLng, $now, $minPerKm) {
            $distA = haversine($currentLat, $currentLng, (float)$a['delivery_lat'], (float)$a['delivery_lng']);
            $distB = haversine($currentLat, $currentLng, (float)$b['delivery_lat'], (float)$b['delivery_lng']);
            $waitA = max(0.0, ($now - strtotime($a['created_at'])) / 60.0);
            $waitB = max(0.0, ($now - strtotime($b['created_at'])) / 60.0);

            $scoreA = $waitA - ($distA * $minPerKm);
            $scoreB = $waitB - ($distB * $minPerKm);

            return $scoreB <=> $scoreA;
        });

        $current = array_shift($remaining);
        $route[] = $current;
        $currentLat = (float)$current['delivery_lat'];
        $currentLng = (float)$current['delivery_lng'];
    }

    return $route;
}

// Mode "cost" — tối đa hóa lợi nhuận biên: profit = fee − dist × cost_per_km.
// Chọn đơn cho lợi nhuận biên cao nhất tại mỗi vòng.
function buildCostOptimalRoute(array $orders, ?array $start, float $costPerKm): array {
    if (count($orders) <= 1) return $orders;

    $remaining  = array_values($orders);
    $route      = [];
    $currentLat = $start['lat'] ?? (float)$remaining[0]['pickup_lat'];
    $currentLng = $start['lng'] ?? (float)$remaining[0]['pickup_lng'];

    while (!empty($remaining)) {
        usort($remaining, function($a, $b) use ($currentLat, $currentLng, $costPerKm) {
            $distA = haversine($currentLat, $currentLng, (float)$a['delivery_lat'], (float)$a['delivery_lng']);
            $distB = haversine($currentLat, $currentLng, (float)$b['delivery_lat'], (float)$b['delivery_lng']);
            $profitA = (float)$a['estimated_fee'] - $distA * $costPerKm;
            $profitB = (float)$b['estimated_fee'] - $distB * $costPerKm;
            return $profitB <=> $profitA;
        });

        $current = array_shift($remaining);
        $route[] = $current;
        $currentLat = (float)$current['delivery_lat'];
        $currentLng = (float)$current['delivery_lng'];
    }

    return $route;
}

$active_menu = match($action) {
    'orders','order_detail' => ($filter_status === 'pending') ? 'pending' : 'orders',
    'suggest_route'         => 'suggest_route',
    'map'                   => 'map',
    default                 => 'dashboard',
};

require_once 'app/views/coordinator/dashboard.php';