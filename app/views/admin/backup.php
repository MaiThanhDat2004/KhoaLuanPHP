<?php
$page_title  = 'Sao lưu dữ liệu';
$active_menu = 'admin_backup';
ob_start();
?>

<?php if($msg): ?>
<div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Sao lưu & Phục hồi dữ liệu</h4>
    <p>Quản lý backup database hệ thống</p>
  </div>
</div>

<div class="row g-3 mb-4">
  <!-- Tạo backup mới -->
  <div class="col-md-5">
    <div class="card-custom" style="border-left:4px solid #16A34A">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:16px">
        <i class="bi bi-cloud-arrow-up me-2" style="color:#16A34A"></i>Tạo backup mới
      </h6>
      <form method="POST" action="index.php?page=admin_backup">
        <input type="hidden" name="act" value="create_backup">
        <div class="mb-3">
          <label class="form-label">Ghi chú (tùy chọn)</label>
          <input type="text" name="note" class="form-control" placeholder="VD: Backup trước khi cập nhật...">
        </div>
        <button type="submit" class="btn-green w-100" style="justify-content:center"
          onclick="return confirm('Tạo backup database ngay bây giờ?')">
          <i class="bi bi-cloud-arrow-up"></i> Tạo Backup Ngay
        </button>
      </form>
    </div>
  </div>

  <!-- Thống kê database -->
  <div class="col-md-7">
    <div class="card-custom">
      <h6 style="font-weight:700;color:var(--navy);margin-bottom:12px">
        <i class="bi bi-database me-2" style="color:var(--orange)"></i>
        Thông tin Database
        <span style="font-size:.78rem;font-weight:400;color:#6b7280;margin-left:8px">
          Tổng: <?= round($total_size/1024, 1) ?> KB
        </span>
      </h6>
      <div class="table-responsive">
        <table class="table mb-0" style="font-size:.82rem">
          <thead>
            <tr><th>Bảng</th><th style="text-align:right">Số bản ghi</th><th style="text-align:right">Dung lượng</th></tr>
          </thead>
          <tbody>
          <?php foreach($db_stats as $t): ?>
          <tr>
            <td><i class="bi bi-table me-1 text-muted"></i><?= htmlspecialchars($t['table_name']) ?></td>
            <td style="text-align:right"><?= number_format($t['table_rows']) ?></td>
            <td style="text-align:right;color:#6b7280"><?= round($t['size']/1024, 1) ?> KB</td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Danh sách backup -->
<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 style="font-weight:700;color:var(--navy);margin:0">
      <i class="bi bi-archive me-2" style="color:var(--orange)"></i>
      Danh sách Backup (<?= count($backup_files) ?> file)
    </h6>
  </div>

  <?php if(empty($backup_files)): ?>
  <div class="text-center py-5">
    <i class="bi bi-archive" style="font-size:3rem;color:#d1d5db"></i>
    <p class="mt-3 text-muted">Chưa có backup nào. Hãy tạo backup đầu tiên!</p>
  </div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Tên file</th>
          <th>Ghi chú</th>
          <th>Người tạo</th>
          <th>Thời gian</th>
          <th style="text-align:right">Kích thước</th>
          <th style="text-align:center">Thao tác</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($backup_files as $i => $f): ?>
      <tr style="<?= $i===0?'background:#f0fdf4':'' ?>">
        <td>
          <div style="display:flex;align-items:center;gap:8px">
            <i class="bi bi-file-earmark-zip" style="color:#16A34A;font-size:1.1rem"></i>
            <div>
              <div style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($f['name']) ?></div>
              <?php if($i===0): ?>
                <span style="background:#dcfce7;color:#15803d;padding:1px 7px;border-radius:10px;font-size:.7rem">Mới nhất</span>
              <?php endif; ?>
            </div>
          </div>
        </td>
        <td style="font-size:.83rem;color:#6b7280"><?= htmlspecialchars($f['note']) ?: '—' ?></td>
        <td style="font-size:.83rem"><?= htmlspecialchars($f['creator']) ?: '—' ?></td>
        <td style="font-size:.83rem;color:#6b7280"><?= date('d/m/Y H:i', $f['mtime']) ?></td>
        <td style="text-align:right;font-size:.83rem"><?= round($f['size']/1024, 1) ?> KB</td>
        <td style="text-align:center">
          <div class="d-flex gap-1 justify-content-center">
            <!-- Download -->
            <a href="index.php?page=admin_backup&action=download&file=<?= urlencode($f['name']) ?>"
               class="btn-navy" style="padding:4px 10px;font-size:.75rem"
               title="Tải xuống">
              <i class="bi bi-download"></i>
            </a>
            <!-- Restore -->
            <form method="POST" action="index.php?page=admin_backup" style="display:inline">
              <input type="hidden" name="act" value="restore_backup">
              <input type="hidden" name="filename" value="<?= htmlspecialchars($f['name']) ?>">
              <button type="submit" class="btn-orange" style="padding:4px 10px;font-size:.75rem"
                title="Phục hồi"
                onclick="return confirm('⚠️ Phục hồi sẽ GHI ĐÈ toàn bộ dữ liệu hiện tại!\n\nFile: <?= htmlspecialchars($f['name']) ?>\n\nBạn có chắc chắn?')">
                <i class="bi bi-arrow-counterclockwise"></i>
              </button>
            </form>
            <!-- Xóa -->
            <form method="POST" action="index.php?page=admin_backup" style="display:inline">
              <input type="hidden" name="act" value="delete_backup">
              <input type="hidden" name="filename" value="<?= htmlspecialchars($f['name']) ?>">
              <button type="submit" class="btn-red" style="padding:4px 10px;font-size:.75rem"
                title="Xóa"
                onclick="return confirm('Xóa file backup này?\n<?= htmlspecialchars($f['name']) ?>')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include 'app/views/layouts/admin.php';