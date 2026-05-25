<?php
requireRole('accountant');

$action = $_GET['action'] ?? 'dashboard';
$msg    = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // Xác nhận đã nhận tiền: chỉ cho phép khi tài xế đã báo cáo (cash_collected/transfer_pending)
    if ($act === 'confirm_payment') {
        $invoice_id = (int)($_POST['invoice_id'] ?? 0);
        $note       = trim($_POST['accountant_note'] ?? '');

        $db   = getDB();
        $stmt = $db->prepare("SELECT i.payment_status, i.payment_method, o.status AS order_status
            FROM invoices i JOIN orders o ON i.order_id=o.id WHERE i.id=?");
        $stmt->bind_param('i', $invoice_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();

        if (!$row) {
            $error = 'Không tìm thấy hóa đơn.';
        } elseif ($row['order_status'] !== 'delivered') {
            $error = 'Chỉ xác nhận khi đơn hàng đã giao thành công.';
        } elseif (!in_array($row['payment_status'], ['cash_collected','transfer_pending'], true)) {
            $error = 'Hóa đơn chưa có báo cáo thanh toán từ tài xế. Yêu cầu tài xế báo cáo trước.';
        } else {
            $ok = InvoiceModel::confirm($invoice_id, $_SESSION['user_id'], $note);
            if ($ok) {
                $msg = $row['payment_method'] === 'transfer'
                    ? 'Đã xác nhận nhận tiền chuyển khoản (đối chiếu sao kê thành công).'
                    : 'Đã xác nhận nhận tiền mặt từ tài xế.';
            } else {
                $error = 'Không xác nhận được — hóa đơn có thể vừa bị thay đổi.';
            }
        }
    }

    // Từ chối báo cáo của tài xế (vd: không thấy GD trong sao kê)
    if ($act === 'reject_payment') {
        $invoice_id = (int)($_POST['invoice_id'] ?? 0);
        $reason     = trim($_POST['reject_reason'] ?? '');
        if ($reason === '') {
            $error = 'Vui lòng nhập lý do từ chối để tài xế hiểu cần làm gì tiếp.';
        } else {
            $ok = InvoiceModel::reject($invoice_id, $_SESSION['user_id'], $reason);
            $msg = $ok ? 'Đã từ chối báo cáo thanh toán. Tài xế sẽ thấy lý do và cần báo cáo lại.'
                       : '';
            if (!$ok) $error = 'Không từ chối được — hóa đơn không ở trạng thái chờ.';
        }
    }

    // Hủy xác nhận (rollback paid → unpaid)
    if ($act === 'cancel_payment') {
        $invoice_id = (int)($_POST['invoice_id'] ?? 0);
        InvoiceModel::cancelConfirm($invoice_id);
        $msg = 'Đã hủy xác nhận thanh toán. Hóa đơn trở về trạng thái chưa thanh toán.';
    }
}

$stats         = InvoiceModel::getStats();
$filter_status = $_GET['status'] ?? '';
$filter_method = $_GET['method'] ?? '';
$search        = trim($_GET['search'] ?? '');
$invoices      = InvoiceModel::getAll($search, $filter_status, $filter_method);
$revenue_chart = InvoiceModel::getRevenueChart();
$period        = $_GET['period'] ?? '30';

// Thống kê nâng cao cho báo cáo
$db = getDB();

// Doanh thu theo ngày (fill đủ ngày)
$rev_by_day = $db->query("
    SELECT DATE(confirmed_at) as date,
           SUM(total_amount) as revenue,
           COUNT(*) as count
    FROM invoices
    WHERE payment_status='paid'
      AND confirmed_at >= DATE_SUB(NOW(), INTERVAL {$period} DAY)
    GROUP BY DATE(confirmed_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

// Doanh thu theo phương thức thanh toán
$rev_by_method = $db->query("
    SELECT payment_method,
           COUNT(*) as count,
           SUM(total_amount) as total
    FROM invoices
    WHERE payment_status='paid'
    GROUP BY payment_method
")->fetch_all(MYSQLI_ASSOC);

// Doanh thu theo loại xe
$rev_by_vehicle = $db->query("
    SELECT vt.name,
           COUNT(i.id) as count,
           SUM(i.total_amount) as total
    FROM invoices i
    JOIN orders o ON i.order_id = o.id
    JOIN vehicle_types vt ON o.vehicle_type_id = vt.id
    WHERE i.payment_status='paid'
    GROUP BY vt.id
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);

// Top khách hàng chi tiêu nhiều nhất
$top_customers = $db->query("
    SELECT u.full_name, u.phone,
           COUNT(i.id) as total_invoices,
           SUM(i.total_amount) as total_spent
    FROM invoices i
    JOIN orders o ON i.order_id = o.id
    JOIN customers c ON o.customer_id = c.id
    JOIN users u ON c.user_id = u.id
    WHERE i.payment_status='paid'
    GROUP BY c.id
    ORDER BY total_spent DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Hóa đơn lớn nhất chưa thu
$big_unpaid = $db->query("
    SELECT i.id, i.total_amount, i.created_at,
           u.full_name as customer_name,
           o.cargo_name, o.status as order_status
    FROM invoices i
    JOIN orders o ON i.order_id = o.id
    JOIN customers c ON o.customer_id = c.id
    JOIN users u ON c.user_id = u.id
    WHERE i.payment_status='unpaid'
    ORDER BY i.total_amount DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Thống kê so sánh đã thu vs chưa thu theo ngày (7 ngày)
$paid_vs_unpaid = $db->query("
    SELECT DATE(created_at) as date,
           SUM(CASE WHEN payment_status='paid' THEN total_amount ELSE 0 END) as paid,
           SUM(CASE WHEN payment_status='unpaid' THEN total_amount ELSE 0 END) as unpaid
    FROM invoices
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetch_all(MYSQLI_ASSOC);

$db->close();

// Fill đủ ngày cho chart doanh thu
$chart_labels = []; $chart_revenue = []; $chart_count = [];
$rev_map = [];
foreach ($rev_by_day as $r) $rev_map[$r['date']] = $r;
for ($i = (int)$period - 1; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[]  = date('d/m', strtotime($d));
    $chart_revenue[] = round(($rev_map[$d]['revenue'] ?? 0) / 1000, 1);
    $chart_count[]   = (int)($rev_map[$d]['count'] ?? 0);
}

// Fill 7 ngày cho paid vs unpaid
$pvu_labels = []; $pvu_paid = []; $pvu_unpaid = [];
$pvu_map = [];
foreach ($paid_vs_unpaid as $r) $pvu_map[$r['date']] = $r;
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $pvu_labels[]  = date('d/m', strtotime($d));
    $pvu_paid[]    = round(($pvu_map[$d]['paid']   ?? 0) / 1000, 1);
    $pvu_unpaid[]  = round(($pvu_map[$d]['unpaid'] ?? 0) / 1000, 1);
}

// Active menu
$active_menu = match($action) {
    'invoices' => ($filter_status === 'unpaid') ? 'unpaid' : 'invoices',
    'report'   => 'report',
    default    => 'dashboard',
};

require_once 'app/views/accountant/dashboard.php';