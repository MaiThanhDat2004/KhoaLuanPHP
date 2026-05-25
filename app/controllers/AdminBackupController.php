<?php
requireRole('admin');

$msg   = '';
$error = '';
$action = $_GET['action'] ?? 'list';

// Thư mục lưu backup
$backup_dir = __DIR__ . '/../../backups/';
if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// ── DOWNLOAD FILE ────────────────────────────────────────────
if ($action === 'download') {
    $filename = basename($_GET['file'] ?? '');
    $filepath = $backup_dir . $filename;
    if ($filename && file_exists($filepath) && str_ends_with($filename, '.sql')) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
    $error  = 'File không tồn tại.';
    $action = 'list';
}

// ── XỬ LÝ POST ──────────────────────────────────────────────

// 1. TẠO BACKUP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'create_backup') {
    $note     = trim($_POST['note'] ?? '');
    $filename = 'backup_' . date('Ymd_His') . '.sql';
    $filepath = $backup_dir . $filename;

    $db = getDB();

    // Lấy danh sách bảng
    $tables = [];
    $result = $db->query("SHOW TABLES");
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }

    $sql = "-- Freight Management Backup\n";
    $sql .= "-- Thời gian: " . date('d/m/Y H:i:s') . "\n";
    $sql .= "-- Ghi chú: " . $note . "\n";
    $sql .= "-- Người tạo: " . $_SESSION['full_name'] . "\n\n";
    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        // Cấu trúc bảng
        $create = $db->query("SHOW CREATE TABLE `$table`")->fetch_assoc();
        $sql .= "-- Bảng: $table\n";
        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql .= $create['Create Table'] . ";\n\n";

        // Dữ liệu
        $rows = $db->query("SELECT * FROM `$table`");
        if ($rows && $rows->num_rows > 0) {
            $sql .= "INSERT INTO `$table` VALUES\n";
            $inserts = [];
            while ($row = $rows->fetch_array(MYSQLI_NUM)) {
                $vals = array_map(function($v) use ($db) {
                    return $v === null ? 'NULL' : "'" . $db->real_escape_string($v) . "'";
                }, $row);
                $inserts[] = "(" . implode(', ', $vals) . ")";
            }
            $sql .= implode(",\n", $inserts) . ";\n\n";
        }
    }

    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

    $db->close();

    if (file_put_contents($filepath, $sql)) {
        $size = filesize($filepath);
        $msg  = "Backup thành công! File: $filename (" . round($size/1024, 1) . " KB)";
        $action = 'list';
    } else {
        $error = 'Không thể ghi file backup. Kiểm tra quyền thư mục.';
    }
}

// 2. XÓA BACKUP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'delete_backup') {
    $filename = basename($_POST['filename'] ?? '');
    $filepath = $backup_dir . $filename;

    if ($filename && file_exists($filepath) && str_ends_with($filename, '.sql')) {
        unlink($filepath);
        $msg = "Đã xóa file backup: $filename";
    } else {
        $error = 'File không tồn tại hoặc không hợp lệ.';
    }
    $action = 'list';
}

// 3. RESTORE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'restore_backup') {
    $filename = basename($_POST['filename'] ?? '');
    $filepath = $backup_dir . $filename;

    if ($filename && file_exists($filepath) && str_ends_with($filename, '.sql')) {
        $sql_content = file_get_contents($filepath);
        $db = getDB();

        // Tách và thực thi từng câu lệnh SQL
        $db->query("SET FOREIGN_KEY_CHECKS=0");
        $statements = array_filter(
            array_map('trim', explode(";\n", $sql_content)),
            fn($s) => !empty($s) && !str_starts_with($s, '--')
        );

        $errors = 0;
        foreach ($statements as $stmt) {
            if (!empty($stmt) && $stmt !== 'SET FOREIGN_KEY_CHECKS=0' && $stmt !== 'SET FOREIGN_KEY_CHECKS=1') {
                if (!$db->query($stmt)) {
                    $errors++;
                }
            }
        }
        $db->query("SET FOREIGN_KEY_CHECKS=1");
        $db->close();

        if ($errors === 0) {
            $msg = "Restore thành công từ file: $filename";
        } else {
            $error = "Restore hoàn tất nhưng có $errors lỗi. Kiểm tra lại dữ liệu.";
        }
    } else {
        $error = 'File backup không tồn tại.';
    }
    $action = 'list';
}

// ── LẤY DANH SÁCH BACKUP ────────────────────────────────────
$backup_files = [];
if (is_dir($backup_dir)) {
    $files = glob($backup_dir . '*.sql');
    rsort($files); // Mới nhất lên đầu
    foreach ($files as $f) {
        $name    = basename($f);
        $size    = filesize($f);
        $mtime   = filemtime($f);

        // Đọc ghi chú từ dòng 3 của file
        $handle  = fopen($f, 'r');
        $note    = '';
        $creator = '';
        for ($i = 0; $i < 5; $i++) {
            $line = fgets($handle);
            if (str_contains($line, 'Ghi chú:')) {
                $note = trim(str_replace('-- Ghi chú:', '', $line));
            }
            if (str_contains($line, 'Người tạo:')) {
                $creator = trim(str_replace('-- Người tạo:', '', $line));
            }
        }
        fclose($handle);

        $backup_files[] = [
            'name'    => $name,
            'size'    => $size,
            'mtime'   => $mtime,
            'note'    => $note,
            'creator' => $creator,
        ];
    }
}

// Thống kê DB
$db    = getDB();
$db_stats = [];
$result = $db->query("
    SELECT table_name, table_rows, data_length + index_length AS size
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
    ORDER BY table_name
");
while ($row = $result->fetch_assoc()) {
    $db_stats[] = $row;
}
$total_size = array_sum(array_column($db_stats, 'size'));
$db->close();

require_once 'app/views/admin/backup.php';