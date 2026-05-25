<?php
requireRole('customer');

$action   = $_GET['action'] ?? 'dashboard';
$customer = CustomerModel::getByUserId($_SESSION['user_id']);

if (!$customer) {
    session_destroy();
    redirect('index.php?page=login');
}
$customer_id = $customer['id'];

// ── CẬP NHẬT THÔNG TIN CÁ NHÂN ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'update_profile') {
    $full_name    = trim($_POST['full_name'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $customer_type= $_POST['customer_type'] ?? 'individual';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_pw   = $_POST['confirm_password'] ?? '';

    if (empty($full_name)) {
        $_SESSION['profile_error'] = 'Họ và tên không được để trống.';
    } elseif ($new_password && strlen($new_password) < 6) {
        $_SESSION['profile_error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
    } elseif ($new_password && $new_password !== $confirm_pw) {
        $_SESSION['profile_error'] = 'Mật khẩu xác nhận không khớp.';
    } else {
        $data = ['full_name'=>$full_name,'phone'=>$phone,'role'=>'customer','status'=>'active'];
        if ($new_password) $data['password'] = password_hash($new_password, PASSWORD_BCRYPT);
        UserModel::update($_SESSION['user_id'], $data);
        CustomerModel::update($customer_id, [
            'customer_type' => $customer_type,
            'company_name'  => $company_name,
            'address'       => $address,
        ]);
        $_SESSION['full_name']      = $full_name;
        $_SESSION['profile_success']= 'Cập nhật thông tin thành công!';
    }
    redirect('index.php?page=customer_dashboard&action=profile');
}

// ── HỦY ĐƠN HÀNG ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'cancel_order') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    // Kiểm tra đơn thuộc khách này và còn pending
    $db   = getDB();
    $stmt = $db->prepare("SELECT o.id, o.status FROM orders o WHERE o.id=? AND o.customer_id=?");
    $stmt->bind_param('ii', $order_id, $customer_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close(); $db->close();

    if ($row && $row['status'] === 'pending') {
        OrderModel::updateStatus($order_id, 'rejected', 'Khách hàng tự hủy đơn');
        OrderModel::log($order_id, $_SESSION['user_id'], 'rejected', 'Khách hàng tự hủy đơn');
        $_SESSION['order_success'] = 'Đã hủy đơn #' . $order_id . ' thành công!';
    } else {
        $_SESSION['order_error'] = 'Không thể hủy đơn này. Chỉ hủy được đơn đang chờ duyệt.';
    }
    redirect('index.php?page=customer_dashboard&action=orders');
}

// ── TẠO ĐƠN HÀNG ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'create_order') {
    $vehicle_type_id  = (int)($_POST['vehicle_type_id'] ?? 0);
    $pickup_name      = trim($_POST['pickup_name'] ?? '');
    $pickup_address   = trim($_POST['pickup_address'] ?? '');
    $pickup_lat       = (float)($_POST['pickup_lat'] ?? 0);
    $pickup_lng       = (float)($_POST['pickup_lng'] ?? 0);
    $delivery_name    = trim($_POST['delivery_name'] ?? '');
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $delivery_lat     = (float)($_POST['delivery_lat'] ?? 0);
    $delivery_lng     = (float)($_POST['delivery_lng'] ?? 0);
    $cargo_name       = trim($_POST['cargo_name'] ?? '');
    $cargo_weight     = (float)($_POST['cargo_weight'] ?? 0);
    $cargo_note       = trim($_POST['cargo_note'] ?? '');
    $distance_km      = (float)($_POST['distance_km'] ?? 0);
    $estimated_fee    = (float)($_POST['estimated_fee'] ?? 0);

    $err = '';
    if ($customer['is_restricted']) {
        $err = 'Tài khoản của bạn đang bị hạn chế. Lý do: ' . $customer['restrict_reason'];
    } elseif (!$vehicle_type_id || empty($pickup_address) || empty($delivery_address) || empty($cargo_name) || !$cargo_weight) {
        $err = 'Vui lòng điền đầy đủ thông tin đơn hàng.';
    } elseif (!$pickup_lat || !$pickup_lng || !$delivery_lat || !$delivery_lng) {
        $err = 'Vui lòng chọn địa chỉ từ gợi ý để xác định tọa độ chính xác.';
    } else {
        // Kiểm tra tải trọng phía server
        $db   = getDB();
        $stmt = $db->prepare("SELECT max_weight FROM vehicle_types WHERE id=?");
        $stmt->bind_param('i', $vehicle_type_id);
        $stmt->execute();
        $vt = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        if (!$vt || $cargo_weight > $vt['max_weight']) {
            $err = 'Khối lượng hàng vượt quá tải trọng tối đa của loại xe đã chọn!';
        }
    }

    if ($err) {
        $_SESSION['order_error'] = $err;
        redirect('index.php?page=customer_dashboard&action=create_order');
    }

    $pickup_id   = LocationModel::create($pickup_name, $pickup_address, $pickup_lat, $pickup_lng);
    $delivery_id = LocationModel::create($delivery_name, $delivery_address, $delivery_lat, $delivery_lng);

    $order_id = OrderModel::create([
        'customer_id'          => $customer_id,
        'vehicle_type_id'      => $vehicle_type_id,
        'pickup_location_id'   => $pickup_id,
        'delivery_location_id' => $delivery_id,
        'cargo_name'           => $cargo_name,
        'cargo_weight'         => $cargo_weight,
        'cargo_note'           => $cargo_note,
        'distance_km'          => $distance_km,
        'estimated_fee'        => $estimated_fee,
    ]);

    InvoiceModel::create($order_id, $estimated_fee);
    OrderModel::log($order_id, $_SESSION['user_id'], 'pending', 'Đơn hàng được tạo bởi khách hàng');

    $_SESSION['order_success'] = 'Tạo đơn vận chuyển thành công! Mã đơn: #' . $order_id;
    redirect('index.php?page=customer_dashboard&action=orders');
}

// ── LẤY DỮ LIỆU ─────────────────────────────────────────────
$db            = getDB();
$vehicle_types = $db->query("SELECT * FROM vehicle_types ORDER BY max_weight")->fetch_all(MYSQLI_ASSOC);
$db->close();

$stats = [
    'total'     => OrderModel::countByCustomer($customer_id),
    'pending'   => OrderModel::countByCustomer($customer_id, 'pending'),
    'transit'   => OrderModel::countByCustomerStatuses($customer_id, ['assigned','picked_up','in_transit']),
    'delivered' => OrderModel::countByCustomer($customer_id, 'delivered'),
];

$orders = OrderModel::getByCustomer($customer_id);

// Chi tiết đơn — kiểm tra đơn thuộc khách hàng này
$order_detail = null;
if ($action === 'order_detail') {
    $oid = (int)($_GET['id'] ?? 0);
    foreach ($orders as $o) {
        if ($o['id'] == $oid) { $order_detail = $o; break; }
    }
    // Không tìm thấy trong danh sách đơn của khách → không có quyền
    if (!$order_detail) {
        redirect('index.php?page=customer_dashboard&action=orders');
    }
}

// Thông tin profile
$profile = null;
if ($action === 'profile') {
    $profile = CustomerModel::getByUserId($_SESSION['user_id']);
}

// Flash messages
$order_error     = $_SESSION['order_error']     ?? ''; unset($_SESSION['order_error']);
$order_success   = $_SESSION['order_success']   ?? ''; unset($_SESSION['order_success']);
$profile_error   = $_SESSION['profile_error']   ?? ''; unset($_SESSION['profile_error']);
$profile_success = $_SESSION['profile_success'] ?? ''; unset($_SESSION['profile_success']);

// Active menu
$active_menu = match($action) {
    'create_order' => 'create_order',
    'orders','order_detail' => 'orders',
    'profile' => 'profile',
    default  => 'dashboard',
};

require_once 'app/views/customer/dashboard.php';