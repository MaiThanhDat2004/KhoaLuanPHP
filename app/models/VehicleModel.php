<?php
class VehicleModel {

    // Lấy tất cả phương tiện
    public static function getAll($search = '', $status = '') {
        $db     = getDB();
        $where  = "WHERE 1=1";
        $params = []; $types = '';
        if ($search) {
            $like   = "%$search%";
            $where .= " AND (v.license_plate LIKE ? OR v.model LIKE ? OR vt.name LIKE ?)";
            $params = array_merge($params, [$like, $like, $like]);
            $types .= 'sss';
        }
        if ($status) {
            $where .= " AND v.status=?";
            $params[] = $status; $types .= 's';
        }
        $stmt = $db->prepare("SELECT v.*, vt.name as type_name, vt.max_weight
            FROM vehicles v JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
            $where ORDER BY v.created_at DESC");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy xe theo ID
    public static function getById($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM vehicles WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Lấy tất cả xe available (không lọc theo loại)
    public static function getAvailable() {
        $db     = getDB();
        $result = $db->query("SELECT v.*, vt.name as type_name, vt.max_weight
            FROM vehicles v JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
            WHERE v.status='available' ORDER BY vt.max_weight")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }
    public static function getAvailableByType($vehicle_type_id) {
        $db     = getDB();
        $stmt   = $db->prepare("SELECT v.*, vt.name as type_name, vt.max_weight
            FROM vehicles v JOIN vehicle_types vt ON v.vehicle_type_id=vt.id
            WHERE v.status IN ('available','in_use') AND v.vehicle_type_id=?
            ORDER BY v.status ASC, v.license_plate");
        $stmt->bind_param('i', $vehicle_type_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close(); $db->close();
        return $result;
    }

    // Tạo phương tiện
    public static function create($data) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO vehicles (vehicle_type_id, license_plate, model) VALUES (?,?,?)");
        $stmt->bind_param('iss', $data['vehicle_type_id'], $data['license_plate'], $data['model']);
        $stmt->execute();
        $id = $db->insert_id;
        $stmt->close(); $db->close();
        return $id;
    }

    // Cập nhật
    public static function update($id, $data) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE vehicles SET vehicle_type_id=?, model=?, status=? WHERE id=?");
        $stmt->bind_param('issi', $data['vehicle_type_id'], $data['model'], $data['status'], $id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Cập nhật trạng thái
    public static function updateStatus($id, $status) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE vehicles SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Xóa
    public static function delete($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM order_assignments WHERE vehicle_id=? LIMIT 1");
        $stmt->bind_param('i', $id); $stmt->execute(); $stmt->store_result();
        if ($stmt->num_rows > 0) { $stmt->close(); $db->close(); return false; }
        $stmt->close();
        $db->query("DELETE FROM vehicles WHERE id=$id");
        $db->close();
        return true;
    }

    // Kiểm tra biển số tồn tại
    public static function plateExists($plate) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM vehicles WHERE license_plate=?");
        $stmt->bind_param('s', $plate); $stmt->execute(); $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close(); $db->close();
        return $exists;
    }

    // Đếm tổng xe
    public static function count() {
        $db     = getDB();
        $result = $db->query("SELECT COUNT(*) c FROM vehicles")->fetch_assoc()['c'];
        $db->close();
        return $result;
    }
}