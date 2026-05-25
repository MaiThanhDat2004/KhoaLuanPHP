<?php
class LocationModel {

    // Tạo địa điểm mới
    public static function create($name, $address, $lat, $lng) {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO locations (name, address, lat, lng) VALUES (?,?,?,?)");
        $stmt->bind_param('ssdd', $name, $address, $lat, $lng);
        $stmt->execute();
        $id = $db->insert_id;
        $stmt->close(); $db->close();
        return $id;
    }

    // Lấy theo ID
    public static function getById($id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM locations WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }
}