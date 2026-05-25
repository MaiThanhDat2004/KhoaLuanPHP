<?php
class UserModel {

    // Lấy user theo email
    public static function getByEmail($email) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy user theo ID
    public static function getById($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy tất cả users (có filter)
    public static function getAll($search = '', $role = '') {
        $db     = getDB();
        $where  = "WHERE 1=1";
        $params = []; $types = '';
        if ($search) {
            $like   = "%$search%";
            $where .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params = array_merge($params, [$like, $like, $like]);
            $types .= 'sss';
        }
        if ($role) {
            $where .= " AND role=?";
            $params[] = $role; $types .= 's';
        }
        $stmt = $db->prepare("SELECT * FROM users $where ORDER BY created_at DESC");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy danh sách tài xế kèm trạng thái đang bận/rảnh
    public static function getDrivers() {
        $db     = getDB();
        $result = $db->query("SELECT u.id, u.full_name, u.phone,
            COUNT(CASE WHEN o.status IN ('assigned','picked_up','in_transit') THEN 1 END) as active_orders
            FROM users u
            LEFT JOIN order_assignments oa ON oa.driver_id=u.id
            LEFT JOIN orders o ON oa.order_id=o.id AND o.status IN ('assigned','picked_up','in_transit')
            WHERE u.role='driver' AND u.status='active'
            GROUP BY u.id ORDER BY active_orders ASC, u.full_name ASC")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Lấy danh sách tài xế kèm vị trí GPS hiện tại
    public static function getDriversWithLocation() {
        $db     = getDB();
        $result = $db->query("
            SELECT u.id, u.full_name, u.phone,
                COUNT(CASE WHEN o.status IN ('assigned','picked_up','in_transit') THEN 1 END) AS active_orders,
                dl.lat, dl.lng, dl.accuracy, dl.updated_at AS gps_updated_at,
                CASE
                    WHEN dl.updated_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE) THEN 1
                    ELSE 0
                END AS has_gps
            FROM users u
            LEFT JOIN order_assignments oa ON oa.driver_id = u.id
            LEFT JOIN orders o ON oa.order_id = o.id AND o.status IN ('assigned','picked_up','in_transit')
            LEFT JOIN driver_locations dl ON dl.driver_id = u.id
            WHERE u.role = 'driver' AND u.status = 'active'
            GROUP BY u.id
            ORDER BY active_orders ASC, u.full_name ASC
        ")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Lấy vị trí GPS hiện tại của 1 tài xế
    public static function getDriverLocation($driver_id) {
        $db   = getDB();
        $stmt = $db->prepare("
            SELECT lat, lng, accuracy, updated_at,
                CASE
                    WHEN updated_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE) THEN 1
                    ELSE 0
                END AS is_fresh
            FROM driver_locations
            WHERE driver_id = ?
        ");
        $stmt->bind_param('i', $driver_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy lịch sử vị trí tài xế (dùng cho tracking)
    public static function getDriverLocationHistory($driver_id, $order_id = null, $limit = 100) {
        $db     = getDB();
        $where  = "WHERE driver_id = ?";
        $params = [$driver_id];
        $types  = 'i';

        if ($order_id) {
            $where   .= " AND order_id = ?";
            $params[] = $order_id;
            $types   .= 'i';
        }

        $stmt = $db->prepare("
            SELECT lat, lng, accuracy, created_at
            FROM driver_location_logs
            $where
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $params[] = $limit;
        $types   .= 'i';
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return array_reverse($result); // Trả về theo thứ tự thời gian tăng dần
    }

    // Tạo user mới
    public static function create($data) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss',
            $data['full_name'], $data['email'],
            $data['phone'], $data['password'], $data['role']
        );
        $stmt->execute();
        $id = $db->insert_id;
        $stmt->close(); $db->close();
        return $id;
    }

    // Cập nhật user
    public static function update($id, $data) {
        $db = getDB();
        if (!empty($data['password'])) {
            $stmt = $db->prepare("UPDATE users SET full_name=?, phone=?, role=?, status=?, password=? WHERE id=?");
            $stmt->bind_param('sssssi', $data['full_name'], $data['phone'], $data['role'], $data['status'], $data['password'], $id);
        } else {
            $stmt = $db->prepare("UPDATE users SET full_name=?, phone=?, role=?, status=? WHERE id=?");
            $stmt->bind_param('ssssi', $data['full_name'], $data['phone'], $data['role'], $data['status'], $id);
        }
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Cập nhật trạng thái
    public static function updateStatus($id, $status) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE users SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Kiểm tra email tồn tại
    public static function emailExists($email) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute(); $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close(); $db->close();
        return $exists;
    }

    // Đếm tổng users
    public static function count() {
        $db     = getDB();
        $result = $db->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }
}