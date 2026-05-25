<?php
class SettingModel {

    // Lấy tất cả settings dạng key => value
    public static function getAll() {
        $db   = getDB();
        $rows = $db->query("SELECT `key`, `value` FROM settings")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $cfg = [];
        foreach ($rows as $r) $cfg[$r['key']] = $r['value'];
        return $cfg;
    }

    // Cập nhật nhiều settings cùng lúc
    public static function updateMany($data) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE settings SET `value`=? WHERE `key`=?");
        foreach ($data as $key => $value) {
            $value = trim($value);
            $stmt->bind_param('ss', $value, $key);
            $stmt->execute();
        }
        $stmt->close(); $db->close();
    }

    // Lấy 1 setting theo key
    public static function get($key) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT `value` FROM settings WHERE `key`=?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result['value'] ?? null;
    }
}