<?php
class CustomerModel {

    // Lấy customer theo user_id
    public static function getByUserId($user_id) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT c.*, u.full_name, u.email, u.phone
            FROM customers c JOIN users u ON c.user_id=u.id WHERE c.user_id=?");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $db->close();
        return $result;
    }

    // Tạo customer
    public static function create($user_id, $type = 'individual', $company = '') {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO customers (user_id, customer_type, company_name) VALUES (?,?,?)");
        $stmt->bind_param('iss', $user_id, $type, $company);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Cập nhật thông tin
    public static function update($id, $data) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE customers SET customer_type=?, company_name=?, address=? WHERE id=?");
        $stmt->bind_param('sssi', $data['customer_type'], $data['company_name'], $data['address'], $id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    // Hạn chế / bỏ hạn chế
    public static function restrict($id, $reason) {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE customers SET is_restricted=1, restrict_reason=? WHERE id=?");
        $stmt->bind_param('si', $reason, $id);
        $stmt->execute(); $stmt->close(); $db->close();
    }

    public static function unrestrict($id) {
        $db   = getDB();
        $db->query("UPDATE customers SET is_restricted=0, restrict_reason=NULL WHERE id=$id");
        $db->close();
    }
}