<?php
class InvoiceModel {

    // Lấy tất cả hóa đơn với JOIN
    public static function getAll($search = '', $status = '', $method = '') {
        $db     = getDB();
        $where  = "WHERE 1=1";
        $params = []; $types = '';
        if ($status === 'unpaid') {
            // "Chưa thanh toán" = tất cả trạng thái khác paid
            $where .= " AND i.payment_status <> 'paid'";
        } elseif ($status === 'awaiting') {
            $where .= " AND i.payment_status IN ('cash_collected','transfer_pending')";
        } elseif ($status === 'paid' || $status === 'rejected') {
            $where .= " AND i.payment_status=?";
            $params[]=$status; $types.='s';
        }
        if ($method) { $where .= " AND i.payment_method=?"; $params[]=$method; $types.='s'; }
        if ($search) {
            $like   = "%$search%";
            $where .= " AND (u.full_name LIKE ? OR u.phone LIKE ? OR o.cargo_name LIKE ?)";
            $params = array_merge($params, [$like, $like, $like]); $types .= 'sss';
        }
        $stmt = $db->prepare("SELECT i.*,
            o.id as order_id, o.cargo_name, o.cargo_weight, o.distance_km, o.status as order_status,
            u.full_name as customer_name, u.phone as customer_phone,
            vt.name as vehicle_type,
            lp.address as pickup_address, ld.address as delivery_address,
            dr.full_name as driver_name,
            uc.full_name as confirmed_by_name,
            ur.full_name as reported_by_name
            FROM invoices i
            JOIN orders o ON i.order_id=o.id
            JOIN customers c ON o.customer_id=c.id
            JOIN users u ON c.user_id=u.id
            JOIN vehicle_types vt ON o.vehicle_type_id=vt.id
            JOIN locations lp ON o.pickup_location_id=lp.id
            JOIN locations ld ON o.delivery_location_id=ld.id
            LEFT JOIN order_assignments oa ON o.id=oa.order_id
            LEFT JOIN users dr ON oa.driver_id=dr.id
            LEFT JOIN users uc ON i.confirmed_by=uc.id
            LEFT JOIN users ur ON i.reported_by=ur.id
            $where ORDER BY i.created_at DESC");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Tạo hóa đơn
    public static function create($order_id, $amount) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO invoices (order_id, total_amount) VALUES (?,?)");
        $stmt->bind_param('id', $order_id, $amount);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Lấy hóa đơn theo order_id (kèm trạng thái hiện tại)
    public static function getByOrder($order_id) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM invoices WHERE order_id=?");
        $stmt->bind_param('i', $order_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $row;
    }

    // Tài xế báo cáo thanh toán (cash → cash_collected, transfer → transfer_pending)
    // KHÔNG đánh dấu là paid — chỉ ghi nhận lời báo. Kế toán mới có thẩm quyền xác nhận.
    public static function reportByDriver($order_id, $driver_id, $method, $reference = '', $note = '') {
        $new_status = ($method === 'transfer') ? 'transfer_pending' : 'cash_collected';
        $ref        = ($method === 'transfer') ? trim($reference) : null;

        $db = getDB();
        $stmt = $db->prepare("UPDATE invoices SET
            payment_method=?, transfer_reference=?, driver_note=?,
            payment_status=?, reported_by=?, reported_at=NOW(),
            confirmed_by=NULL, confirmed_at=NULL, accountant_note=NULL
            WHERE order_id=?");
        $stmt->bind_param('ssssii', $method, $ref, $note, $new_status, $driver_id, $order_id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close(); $db->close();
        return $affected > 0;
    }

    // Kế toán xác nhận đã nhận tiền (từ cash_collected hoặc transfer_pending → paid)
    public static function confirm($invoice_id, $user_id, $note = '') {
        $db = getDB();
        $stmt = $db->prepare("UPDATE invoices SET
            payment_status='paid', confirmed_by=?, confirmed_at=NOW(), accountant_note=?
            WHERE id=? AND payment_status IN ('cash_collected','transfer_pending')");
        $stmt->bind_param('isi', $user_id, $note, $invoice_id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close(); $db->close();
        return $affected > 0;
    }

    // Kế toán từ chối báo cáo của tài xế (vd: không thấy GD trong sao kê)
    // Chuyển về rejected — tài xế có thể báo lại sau khi liên hệ khách
    public static function reject($invoice_id, $user_id, $reason) {
        $db = getDB();
        $stmt = $db->prepare("UPDATE invoices SET
            payment_status='rejected', confirmed_by=?, confirmed_at=NOW(), accountant_note=?
            WHERE id=? AND payment_status IN ('cash_collected','transfer_pending')");
        $stmt->bind_param('isi', $user_id, $reason, $invoice_id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close(); $db->close();
        return $affected > 0;
    }

    // Hủy xác nhận đã thanh toán (rollback paid → unpaid). Dùng cho thao tác sửa lỗi.
    public static function cancelConfirm($invoice_id) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE invoices SET
            payment_status='unpaid', confirmed_by=NULL, confirmed_at=NULL,
            reported_by=NULL, reported_at=NULL, transfer_reference=NULL,
            driver_note=NULL, accountant_note=NULL
            WHERE id=?");
        $stmt->bind_param('i', $invoice_id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Thống kê
    public static function getStats() {
        $db = getDB();
        $stats = [
            'total'           => $db->query("SELECT COUNT(*) c FROM invoices")->fetch_assoc()['c'],
            'unpaid'          => $db->query("SELECT COUNT(*) c FROM invoices WHERE payment_status IN ('unpaid','rejected')")->fetch_assoc()['c'],
            'awaiting'        => $db->query("SELECT COUNT(*) c FROM invoices WHERE payment_status IN ('cash_collected','transfer_pending')")->fetch_assoc()['c'],
            'paid'            => $db->query("SELECT COUNT(*) c FROM invoices WHERE payment_status='paid'")->fetch_assoc()['c'],
            'revenue'         => $db->query("SELECT COALESCE(SUM(total_amount),0) s FROM invoices WHERE payment_status='paid'")->fetch_assoc()['s'],
            'pending_revenue' => $db->query("SELECT COALESCE(SUM(total_amount),0) s FROM invoices WHERE payment_status IN ('unpaid','cash_collected','transfer_pending','rejected')")->fetch_assoc()['s'],
        ];
        $db->close();
        return $stats;
    }

    // Báo cáo doanh thu theo ngày
    public static function getRevenueChart() {
        $db     = getDB();
        $result = $db->query("SELECT DATE(confirmed_at) as date, SUM(total_amount) as total
            FROM invoices WHERE payment_status='paid' AND confirmed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(confirmed_at) ORDER BY date ASC")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Đếm hóa đơn chưa thu (bao gồm cả các trạng thái chờ xử lý)
    public static function countUnpaid() {
        $db     = getDB();
        $result = $db->query("SELECT COUNT(*) c FROM invoices WHERE payment_status <> 'paid'")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }

    // Đếm hóa đơn chờ kế toán xử lý (cash_collected hoặc transfer_pending)
    public static function countAwaiting() {
        $db     = getDB();
        $result = $db->query("SELECT COUNT(*) c FROM invoices WHERE payment_status IN ('cash_collected','transfer_pending')")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }
}