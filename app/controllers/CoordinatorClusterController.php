<?php
requireRole('coordinator');

// ── CLUSTER ĐƠN HÀNG ────────────────────────────────────────
// Gom các đơn đang chờ phân công có điểm giao gần nhau vào cùng 1 nhóm
// Logic: nếu khoảng cách giữa 2 điểm giao < $threshold km → cùng nhóm

$threshold = (float)($_GET['threshold'] ?? 10); // km, mặc định 10km
$msg       = '';
$error     = '';

// Xử lý phân công cả nhóm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'assign_cluster') {
    $order_ids  = $_POST['order_ids'] ?? [];
    $driver_id  = (int)($_POST['driver_id'] ?? 0);
    $vehicle_id = (int)($_POST['vehicle_id'] ?? 0);
    $note       = trim($_POST['note'] ?? '');

    if (empty($order_ids) || !$driver_id || !$vehicle_id) {
        $error = 'Vui lòng chọn đầy đủ tài xế và phương tiện.';
    } else {
        $db = getDB();

        // Kiểm tra tổng khối lượng vs tải trọng xe
        $ids_str = implode(',', array_map('intval', $order_ids));
        $total_weight = $db->query("SELECT SUM(cargo_weight) w FROM orders WHERE id IN ($ids_str)")->fetch_assoc()['w'];
        $max_weight   = $db->query("SELECT vt.max_weight FROM vehicles v JOIN vehicle_types vt ON v.vehicle_type_id=vt.id WHERE v.id=$vehicle_id")->fetch_assoc()['max_weight'];

        if ($total_weight > $max_weight) {
            $error = "Tổng khối lượng ({$total_weight}kg) vượt tải trọng xe ({$max_weight}kg)!";
        } else {
            // Đếm đơn hiện tại (chỉ cảnh báo, không chặn)
            $stmt = $db->prepare("SELECT COUNT(*) c FROM orders o JOIN order_assignments oa ON o.id=oa.order_id WHERE oa.driver_id=? AND o.status IN ('assigned','picked_up','in_transit')");
            $stmt->bind_param('i', $driver_id); $stmt->execute();
            $active_count = $stmt->get_result()->fetch_assoc()['c']; $stmt->close();

            // Phân công từng đơn trong nhóm
            foreach ($order_ids as $oid) {
                $oid = (int)$oid;
                $db->query("DELETE FROM order_assignments WHERE order_id=$oid");
                $stmt = $db->prepare("INSERT INTO order_assignments (order_id, driver_id, vehicle_id, note) VALUES (?,?,?,?)");
                $stmt->bind_param('iiis', $oid, $driver_id, $vehicle_id, $note);
                $stmt->execute(); $stmt->close();

                OrderModel::updateStatus($oid, 'assigned');
                OrderModel::log($oid, $_SESSION['user_id'], 'assigned', 'Phân công theo nhóm cluster');
            }
            VehicleModel::updateStatus($vehicle_id, 'in_use');
            $warn = $active_count > 0 ? " (Tài xế đang có $active_count đơn khác)" : '';
            $msg  = 'Đã phân công ' . count($order_ids) . ' đơn cho tài xế thành công!' . $warn;
        }
        $db->close();
    }
}

// ── LẤY ĐƠN HÀNG CHỜ PHÂN CÔNG ─────────────────────────────
$db = getDB();
$pending_orders = $db->query("SELECT o.id, o.cargo_name, o.cargo_weight, o.estimated_fee,
    lp.address as pickup_address, lp.lat as pickup_lat, lp.lng as pickup_lng,
    ld.address as delivery_address, ld.lat as delivery_lat, ld.lng as delivery_lng,
    vt.name as vehicle_type_name, vt.max_weight
    FROM orders o
    JOIN locations lp ON o.pickup_location_id=lp.id
    JOIN locations ld ON o.delivery_location_id=ld.id
    JOIN vehicle_types vt ON o.vehicle_type_id=vt.id
    WHERE o.status='approved'
    ORDER BY o.created_at ASC")->fetch_all(MYSQLI_ASSOC);
$db->close();

$drivers  = UserModel::getDrivers();
$vehicles = VehicleModel::getAll();

// ── THUẬT TOÁN CLUSTERING ────────────────────────────────────
// Dùng greedy clustering: mỗi đơn chưa được nhóm sẽ tạo nhóm mới
// Các đơn trong vòng $threshold km sẽ được gom vào cùng nhóm
$clusters   = [];
$clustered  = array_fill(0, count($pending_orders), false);

for ($i = 0; $i < count($pending_orders); $i++) {
    if ($clustered[$i]) continue;

    $cluster = [$pending_orders[$i]];
    $clustered[$i] = true;

    for ($j = $i + 1; $j < count($pending_orders); $j++) {
        if ($clustered[$j]) continue;

        $dist = haversineCluster(
            $pending_orders[$i]['delivery_lat'], $pending_orders[$i]['delivery_lng'],
            $pending_orders[$j]['delivery_lat'], $pending_orders[$j]['delivery_lng']
        );

        if ($dist <= $threshold) {
            $cluster[]     = $pending_orders[$j];
            $clustered[$j] = true;
        }
    }
    $clusters[] = $cluster;
}

function haversineCluster($lat1,$lng1,$lat2,$lng2){
    $R=6371;
    $dLat=($lat2-$lat1)*M_PI/180; $dLng=($lng2-$lng1)*M_PI/180;
    $a=sin($dLat/2)*sin($dLat/2)+cos($lat1*M_PI/180)*cos($lat2*M_PI/180)*sin($dLng/2)*sin($dLng/2);
    return $R*2*atan2(sqrt($a),sqrt(1-$a));
}

require_once 'app/views/coordinator/cluster.php';