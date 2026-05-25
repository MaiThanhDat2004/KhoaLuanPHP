<?php
class OrderModel {

    // Lấy tất cả đơn hàng với JOIN đầy đủ
    public static function getAll($where = '', $params = [], $types = '') {
        $db   = getDB();
        $sql  = "SELECT o.*,
            c.id as customer_id, c.is_restricted,
            u.full_name as customer_name, u.phone as customer_phone,
            vt.name as vehicle_type_name, vt.max_weight,
            lp.address as pickup_address, lp.lat as pickup_lat, lp.lng as pickup_lng,
            ld.address as delivery_address, ld.lat as delivery_lat, ld.lng as delivery_lng,
            dr.full_name as driver_name, dr.phone as driver_phone,
            vh.license_plate, vt2.name as assigned_vehicle_type,
            i.id AS invoice_id, i.total_amount, i.payment_status, i.payment_method,
            i.transfer_reference, i.driver_note, i.accountant_note, i.reported_at, i.confirmed_at
            FROM orders o
            JOIN customers c ON o.customer_id=c.id
            JOIN users u ON c.user_id=u.id
            JOIN vehicle_types vt ON o.vehicle_type_id=vt.id
            JOIN locations lp ON o.pickup_location_id=lp.id
            JOIN locations ld ON o.delivery_location_id=ld.id
            LEFT JOIN order_assignments oa ON o.id=oa.order_id
            LEFT JOIN users dr ON oa.driver_id=dr.id
            LEFT JOIN vehicles vh ON oa.vehicle_id=vh.id
            LEFT JOIN vehicle_types vt2 ON vh.vehicle_type_id=vt2.id
            LEFT JOIN invoices i ON o.id=i.order_id
            " . ($where ? "WHERE $where" : '') . "
            ORDER BY o.created_at DESC";
        $stmt = $db->prepare($sql);
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy đơn theo ID
    public static function getById($id) {
        $orders = self::getAll("o.id=?", [$id], 'i');
        return $orders[0] ?? null;
    }

    // Lấy đơn theo khách hàng
    public static function getByCustomer($customer_id) {
        return self::getAll("o.customer_id=?", [$customer_id], 'i');
    }

    // Lấy đơn theo trạng thái
    public static function getByStatus($status) {
        return self::getAll("o.status=?", [$status], 's');
    }

    // Lấy đơn theo tài xế
    public static function getByDriver($driver_id, $status = '') {
        $db  = getDB();
        $where = "WHERE oa.driver_id=?" . ($status ? " AND o.status=?" : '');
        $sql = "SELECT o.*,
            u.full_name as customer_name, u.phone as customer_phone,
            vt.name as vehicle_type_name,
            lp.address as pickup_address, lp.lat as pickup_lat, lp.lng as pickup_lng,
            ld.address as delivery_address, ld.lat as delivery_lat, ld.lng as delivery_lng,
            v.license_plate, vt2.name as vehicle_type,
            i.id AS invoice_id, i.total_amount, i.payment_status, i.payment_method,
            i.transfer_reference, i.driver_note, i.accountant_note, i.reported_at, i.confirmed_at,
            oa.note as assign_note
            FROM orders o
            JOIN order_assignments oa ON o.id=oa.order_id
            JOIN customers c ON o.customer_id=c.id
            JOIN users u ON c.user_id=u.id
            JOIN vehicle_types vt ON o.vehicle_type_id=vt.id
            JOIN locations lp ON o.pickup_location_id=lp.id
            JOIN locations ld ON o.delivery_location_id=ld.id
            JOIN vehicles v ON oa.vehicle_id=v.id
            JOIN vehicle_types vt2 ON v.vehicle_type_id=vt2.id
            LEFT JOIN invoices i ON o.id=i.order_id
            $where ORDER BY o.created_at DESC";
        $stmt = $db->prepare($sql);
        if ($status) {
            $stmt->bind_param('is', $driver_id, $status);
        } else {
            $stmt->bind_param('i', $driver_id);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Tạo đơn hàng mới
    public static function create($data) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO orders 
            (customer_id, vehicle_type_id, pickup_location_id, delivery_location_id,
             cargo_name, cargo_weight, cargo_note, distance_km, estimated_fee)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('iiiiisddd',
            $data['customer_id'], $data['vehicle_type_id'],
            $data['pickup_location_id'], $data['delivery_location_id'],
            $data['cargo_name'], $data['cargo_weight'], $data['cargo_note'],
            $data['distance_km'], $data['estimated_fee']
        );
        $stmt->execute();
        $id = $db->insert_id;
        $stmt->close(); $db->close();
        return $id;
    }

    // Cập nhật trạng thái
    public static function updateStatus($order_id, $status, $reject_reason = '') {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE orders SET status=?, reject_reason=? WHERE id=?");
        $stmt->bind_param('ssi', $status, $reject_reason, $order_id);
        $stmt->execute();
        $stmt->close(); $db->close();
    }

    // Đếm theo trạng thái
    public static function countByStatus($status) {
        $db     = getDB();
        $result = $db->query("SELECT COUNT(*) c FROM orders WHERE status='$status'")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }

    // Đếm theo trạng thái nhiều giá trị
    public static function countByStatuses(array $statuses) {
        $db   = getDB();
        $in   = implode("','", $statuses);
        $result = $db->query("SELECT COUNT(*) c FROM orders WHERE status IN ('$in')")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }

    // Log trạng thái
    public static function log($order_id, $user_id, $status, $note = '') {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO order_status_logs (order_id, changed_by, new_status, note) VALUES (?,?,?,?)");
        $stmt->bind_param('iiss', $order_id, $user_id, $status, $note);
        $stmt->execute();
        $stmt->close(); $db->close();
    }

    // Lấy log theo đơn
    public static function getLogs($order_id) {
        $db   = getDB();
        $result = $db->query("SELECT sl.*, u.full_name FROM order_status_logs sl
            JOIN users u ON sl.changed_by=u.id
            WHERE sl.order_id=$order_id ORDER BY sl.created_at ASC")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Tổng đơn của khách
    public static function countByCustomer($customer_id, $status = '') {
        $db = getDB();
        $where = "customer_id=$customer_id" . ($status ? " AND status='$status'" : '');
        $result = $db->query("SELECT COUNT(*) c FROM orders WHERE $where")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }

    // Đếm đơn của khách theo nhiều trạng thái
    public static function countByCustomerStatuses($customer_id, array $statuses) {
        $db   = getDB();
        $in   = implode("','", $statuses);
        $result = $db->query("SELECT COUNT(*) c FROM orders WHERE customer_id=$customer_id AND status IN ('$in')")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }
}