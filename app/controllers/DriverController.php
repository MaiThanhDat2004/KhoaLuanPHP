<?php
requireRole('driver');

$action = $_GET['action'] ?? 'dashboard';
$msg    = '';
$error  = '';
$uid    = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // Cập nhật trạng thái đơn
    if ($act === 'update_status') {
        $oid        = (int)($_POST['order_id'] ?? 0);
        $new_status = $_POST['new_status'] ?? '';
        $note       = trim($_POST['note'] ?? '');
        $allowed    = ['picked_up','in_transit','delivered','failed'];

        // Kiểm tra đơn thuộc tài xế này
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM order_assignments WHERE order_id=? AND driver_id=?");
        $stmt->bind_param('ii', $oid, $uid);
        $stmt->execute(); $stmt->store_result();
        $is_mine = $stmt->num_rows > 0;
        $stmt->close(); $db->close();

        if ($is_mine && in_array($new_status, $allowed)) {
            OrderModel::updateStatus($oid, $new_status);
            OrderModel::log($oid, $uid, $new_status, $note);

            // Giải phóng xe khi giao xong
            if (in_array($new_status, ['delivered','failed'])) {
                $db   = getDB();
                $stmt = $db->prepare("SELECT vehicle_id FROM order_assignments WHERE order_id=?");
                $stmt->bind_param('i', $oid); $stmt->execute();
                $vid = $stmt->get_result()->fetch_assoc()['vehicle_id'] ?? 0;
                $stmt->close(); $db->close();
                if ($vid) VehicleModel::updateStatus($vid, 'available');
            }
            $msg = 'Cập nhật trạng thái thành công!';
        } else {
            $error = 'Không thể cập nhật trạng thái này.';
        }
        $action     = 'order_detail';
        $_GET['id'] = $oid;
    }

    // Tài xế báo cáo thanh toán (cash_collected hoặc transfer_pending)
    // KHÔNG đánh dấu là paid — chỉ là báo cáo, kế toán mới xác nhận
    if ($act === 'report_payment') {
        $oid       = (int)($_POST['order_id'] ?? 0);
        $method    = $_POST['payment_method'] ?? 'cash';
        $reference = trim($_POST['transfer_reference'] ?? '');
        $note      = trim($_POST['driver_note'] ?? '');

        // Kiểm tra đơn thuộc tài xế này
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM order_assignments WHERE order_id=? AND driver_id=?");
        $stmt->bind_param('ii', $oid, $uid);
        $stmt->execute(); $stmt->store_result();
        $is_mine = $stmt->num_rows > 0;
        $stmt->close(); $db->close();

        // Kiểm tra trạng thái đơn — chỉ báo cáo được khi đã giao xong
        $cur_order = OrderModel::getById($oid);
        $order_ok  = $cur_order && $cur_order['status'] === 'delivered';

        // Validate
        if (!$is_mine) {
            $error = 'Không có quyền thao tác đơn này.';
        } elseif (!$order_ok) {
            $error = 'Chỉ báo cáo thanh toán khi đơn đã giao thành công.';
        } elseif (!in_array($method, ['cash','transfer'], true)) {
            $error = 'Hình thức thanh toán không hợp lệ.';
        } elseif ($method === 'transfer' && $reference === '') {
            $error = 'Vui lòng nhập mã giao dịch / nội dung chuyển khoản để kế toán đối chiếu.';
        } else {
            $ok = InvoiceModel::reportByDriver($oid, $uid, $method, $reference, $note);
            if ($ok) {
                $msg = $method === 'transfer'
                    ? 'Đã báo cáo khách chuyển khoản (mã GD: ' . htmlspecialchars($reference) . '). Đang chờ kế toán đối chiếu sao kê.'
                    : 'Đã báo cáo thu tiền mặt. Đang chờ kế toán xác nhận sau khi nộp két.';
            } else {
                $error = 'Không cập nhật được hóa đơn (có thể đơn chưa có hóa đơn).';
            }
        }
        $action     = 'order_detail';
        $_GET['id'] = $oid;
    }
}

// ── LẤY DỮ LIỆU ─────────────────────────────────────────────
$db = getDB(); // KHẮC PHỤC LỖI TẠI ĐÂY: Khởi tạo biến $db

$all_driver_orders = OrderModel::getByDriver($uid);
$stats = [
    'assigned'  => count(array_filter($all_driver_orders, fn($o)=>$o['status']==='assigned')),
    'transit'   => count(array_filter($all_driver_orders, fn($o)=>in_array($o['status'],['picked_up','in_transit']))),
    'delivered' => count(array_filter($all_driver_orders, fn($o)=>$o['status']==='delivered')),
    'failed'    => count(array_filter($all_driver_orders, fn($o)=>$o['status']==='failed')),
];

// Lấy kế hoạch lộ trình từ coordinator (nếu có)
// Nếu không có → tự tính Nearest Neighbor
$route_plan       = null;
$route_suggestion = [];
$route_start      = null;
$active_orders    = array_values(array_filter($all_driver_orders, fn($o) => in_array($o['status'], ['assigned','picked_up','in_transit'])));

if (!empty($active_orders)) {
    // Kiểm tra coordinator đã gửi phương án chưa
    $stmt = $db->prepare("SELECT * FROM driver_route_plans WHERE driver_id=? AND is_active=1 ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $route_plan = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($route_plan) {
        // Dùng thứ tự coordinator đã chọn
        $order_ids = json_decode($route_plan['route_order'], true);
        $ordered   = [];
        foreach ($order_ids as $oid) {
            foreach ($active_orders as $o) {
                if ($o['id'] == $oid) { $ordered[] = $o; break; }
            }
        }
        // Thêm đơn không có trong plan (nếu có đơn mới)
        foreach ($active_orders as $o) {
            if (!in_array($o['id'], $order_ids)) $ordered[] = $o;
        }
        $route_suggestion = $ordered;
    } else {
        // Tự tính Nearest Neighbor từ GPS
        $stmt = $db->prepare("
            SELECT lat AS start_lat, lng AS start_lng, 'GPS thực tế' AS start_label, 0 AS priority
            FROM driver_locations
            WHERE driver_id=? AND updated_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)
            UNION ALL
            SELECT lp.lat, lp.lng, CONCAT('Điểm nhận: ', LEFT(lp.address,50)), 
                CASE o.status WHEN 'in_transit' THEN 1 WHEN 'picked_up' THEN 2 ELSE 3 END
            FROM orders o
            JOIN order_assignments oa ON o.id=oa.order_id
            JOIN locations lp ON lp.id=o.pickup_location_id
            WHERE oa.driver_id=? AND o.status IN ('assigned','picked_up','in_transit')
            ORDER BY priority ASC LIMIT 1
        ");
        $stmt->bind_param('ii', $uid, $uid);
        $stmt->execute();
        $start_row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $route_start = $start_row ? [
            'lat'   => (float)$start_row['start_lat'],
            'lng'   => (float)$start_row['start_lng'],
            'label' => $start_row['start_label'],
        ] : null;

        if (count($active_orders) > 1 && $route_start) {
            $remaining = $active_orders;
            $route     = [];
            $curLat    = $route_start['lat'];
            $curLng    = $route_start['lng'];
            while (!empty($remaining)) {
                $nearestIdx = 0; $nearestDist = PHP_FLOAT_MAX;
                foreach ($remaining as $idx => $o) {
                    $dLat = ((float)$o['delivery_lat'] - $curLat) * M_PI / 180;
                    $dLng = ((float)$o['delivery_lng'] - $curLng) * M_PI / 180;
                    $a    = sin($dLat/2)*sin($dLat/2) + cos($curLat*M_PI/180)*cos((float)$o['delivery_lat']*M_PI/180)*sin($dLng/2)*sin($dLng/2);
                    $dist = 6371 * 2 * atan2(sqrt($a), sqrt(1-$a));
                    if ($dist < $nearestDist) { $nearestDist = $dist; $nearestIdx = $idx; }
                }
                $current = $remaining[$nearestIdx];
                $route[] = $current;
                $curLat  = (float)$current['delivery_lat'];
                $curLng  = (float)$current['delivery_lng'];
                array_splice($remaining, $nearestIdx, 1);
            }
            $route_suggestion = $route;
        } else {
            $route_suggestion = $active_orders;
        }
    }
}

// Lấy thông báo chưa đọc
$notifications = [];
$unread_count  = 0;
$stmt = $db->prepare("SELECT * FROM driver_notifications WHERE driver_id=? ORDER BY created_at DESC LIMIT 20");
$stmt->bind_param('i', $uid);
$stmt->execute();
$notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$unread_count = count(array_filter($notifications, fn($n) => !$n['is_read']));

// Đánh dấu đã đọc nếu đang xem thông báo
if ($action === 'notifications') {
    $db->query("UPDATE driver_notifications SET is_read=1 WHERE driver_id=$uid AND is_read=0");
    $unread_count = 0;
}

$db->close();

$filter_status = $_GET['status'] ?? '';
$orders        = $filter_status ? OrderModel::getByDriver($uid, $filter_status) : $all_driver_orders;

// Chi tiết đơn
$order_detail = null;
$status_logs  = [];
if ($action === 'order_detail') {
    $oid = (int)($_GET['id'] ?? 0);
    foreach ($all_driver_orders as $o) {
        if ($o['id'] == $oid) { $order_detail = $o; break; }
    }
    if (!$order_detail) {
        $tmp = OrderModel::getById($oid);
        if ($tmp) $order_detail = $tmp;
    }
    if ($order_detail) {
        $status_logs = OrderModel::getLogs($oid);
    }
}

// Active menu
$active_menu = match(true) {
    $action === 'orders' && $filter_status === 'assigned'   => 'assigned',
    $action === 'orders' && $filter_status === 'in_transit' => 'in_transit',
    $action === 'orders' || $action === 'order_detail'      => 'orders',
    default => 'dashboard',
};

require_once 'app/views/driver/dashboard.php';