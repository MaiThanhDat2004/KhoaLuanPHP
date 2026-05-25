<?php
class VehicleTypeModel {

    // Lấy tất cả loại xe (kèm số lượng xe)
    public static function getAll() {
        $db     = getDB();
        $result = $db->query("SELECT vt.*, COUNT(v.id) as vehicle_count
            FROM vehicle_types vt
            LEFT JOIN vehicles v ON v.vehicle_type_id=vt.id
            GROUP BY vt.id ORDER BY vt.max_weight ASC")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Lấy tất cả (không kèm count — dùng cho dropdown)
    public static function getAllSimple() {
        $db     = getDB();
        $result = $db->query("SELECT * FROM vehicle_types ORDER BY max_weight ASC")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $result;
    }

    // Lấy theo ID
    public static function getById($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM vehicle_types WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Tạo mới
    public static function create($data) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO vehicle_types (name, max_weight, base_fee, fee_per_km, description) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sddds',
            $data['name'], $data['max_weight'],
            $data['base_fee'], $data['fee_per_km'], $data['description']
        );
        $stmt->execute();
        $id = $db->insert_id;
        $stmt->close(); $db->close();
        return $id;
    }

    // Cập nhật
    public static function update($id, $data) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE vehicle_types SET name=?, max_weight=?, base_fee=?, fee_per_km=?, description=? WHERE id=?");
        $stmt->bind_param('sdddsi',
            $data['name'], $data['max_weight'],
            $data['base_fee'], $data['fee_per_km'], $data['description'], $id
        );
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Cập nhật giá hàng loạt (dùng cho trang bảng giá)
    public static function updatePricing($ids, $base_fees, $fee_per_kms) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE vehicle_types SET base_fee=?, fee_per_km=? WHERE id=?");
        foreach ($ids as $i => $id) {
            $base_fee   = (float)($base_fees[$i] ?? 0);
            $fee_per_km = (float)($fee_per_kms[$i] ?? 0);
            $id         = (int)$id;
            if ($base_fee > 0 && $fee_per_km > 0) {
                $stmt->bind_param('ddi', $base_fee, $fee_per_km, $id);
                $stmt->execute();
            }
        }
        $stmt->close(); $db->close();
    }

    // Xóa (kiểm tra còn xe không)
    public static function delete($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM vehicles WHERE vehicle_type_id=? LIMIT 1");
        $stmt->bind_param('i', $id); $stmt->execute(); $stmt->store_result();
        if ($stmt->num_rows > 0) { $stmt->close(); $db->close(); return false; }
        $stmt->close();
        $db->query("DELETE FROM vehicle_types WHERE id=$id");
        $db->close();
        return true;
    }
}