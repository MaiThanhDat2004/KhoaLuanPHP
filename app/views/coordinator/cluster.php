<?php
$page_title  = 'Cluster đơn hàng';
$active_menu = 'cluster';
$cluster_colors = ['#1A3C5E','#16A34A','#D97706','#7C3AED','#DC2626','#0891B2'];
ob_start();
?>

<style>
.modal-custom{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  z-index:9999;
  align-items:center;
  justify-content:center;
  padding:20px;
}
.modal-custom.show{
  display:flex;
}
.modal-box{
  background:#fff;
  width:100%;
  max-width:520px;
  border-radius:18px;
  padding:24px;
  box-shadow:0 24px 64px rgba(0,0,0,.2);
}
.btn-green{
  background:#16A34A;
  border:none;
  color:#fff;
  border-radius:10px;
  padding:9px 20px;
  font-size:.9rem;
  font-weight:600;
  display:inline-flex;
  align-items:center;
  gap:8px;
  text-decoration:none;
  transition:background .2s;
  cursor:pointer;
}
.btn-green:hover{
  background:#15803D;
  color:#fff;
}
</style>

<?php if($msg): ?><div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="page-header d-flex justify-content-between align-items-start">
  <div>
    <h4>Cluster đơn hàng</h4>
    <p>Gom các đơn có điểm giao gần nhau để phân công tối ưu</p>
  </div>
</div>

<div class="card-custom mb-3">
  <form method="GET" action="index.php" class="row g-2 align-items-end">
    <input type="hidden" name="page" value="coordinator_cluster">
    <div class="col-md-4">
      <label class="form-label">Ngưỡng khoảng cách cluster (km)</label>
      <div class="d-flex align-items-center gap-2">
        <input type="range" name="threshold" min="1" max="50" value="<?= $threshold ?>"
               class="form-range" oninput="document.getElementById('threshold-val').textContent=this.value">
        <span id="threshold-val" style="min-width:40px;font-weight:700;color:var(--orange)"><?= $threshold ?></span>
        <span style="font-size:.82rem;color:#6b7280">km</span>
      </div>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn-orange"><i class="bi bi-diagram-3"></i> Phân nhóm</button>
    </div>
  </form>
</div>

<div class="row g-3">
  <div class="col-md-7">
    <?php if(empty($pending_orders)): ?>
      <div class="card-custom text-center py-5">
        <i class="bi bi-check2-all" style="font-size:3rem;color:#d1d5db"></i>
        <p class="mt-3 text-muted">Không có đơn nào chờ phân công</p>
      </div>
    <?php else: ?>
    <?php
    foreach($clusters as $ci=>$cluster):
      $color        = $cluster_colors[$ci % count($cluster_colors)];
      $total_weight = array_sum(array_column($cluster,'cargo_weight'));
      $total_fee    = array_sum(array_column($cluster,'estimated_fee'));
      $order_ids    = array_column($cluster,'id');
    ?>
    <div class="card-custom mb-3" style="border-left:4px solid <?= $color ?>">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <strong style="color:<?= $color ?>">
            <i class="bi bi-collection me-1"></i>
            Nhóm <?= $ci+1 ?> — <?= count($cluster) ?> đơn
          </strong>
          <div style="font-size:.8rem;color:#6b7280;margin-top:2px">
            Tổng: <?= number_format($total_weight,1) ?>kg &nbsp;·&nbsp;
            <span style="color:var(--orange);font-weight:600"><?= number_format($total_fee) ?>đ</span>
          </div>
        </div>
        <button class="btn-orange" style="padding:6px 14px;font-size:.82rem"
          onclick='openAssign(<?= json_encode($order_ids) ?>, <?= (int)($ci+1) ?>, <?= (float)$total_weight ?>)'>
          <i class="bi bi-person-check"></i> Phân công nhóm
        </button>
      </div>
      <div class="table-responsive">
        <table class="table mb-0" style="font-size:.84rem">
          <thead><tr><th>Mã đơn</th><th>Hàng hóa</th><th>Điểm giao</th><th>KL</th><th>Phí</th></tr></thead>
          <tbody>
          <?php foreach($cluster as $o): ?>
          <tr>
            <td><strong style="color:var(--navy)">#<?= $o['id'] ?></strong></td>
            <td><?= htmlspecialchars($o['cargo_name']) ?></td>
            <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.78rem"><?= htmlspecialchars($o['delivery_address']) ?></td>
            <td><?= $o['cargo_weight'] ?>kg</td>
            <td style="color:var(--orange);font-weight:600"><?= number_format($o['estimated_fee']) ?>đ</td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="col-md-5">
    <div class="card-custom" style="position:sticky;top:20px">
      <div class="section-title">Bản đồ phân nhóm</div>
      <div id="cluster-map" style="height:400px;border-radius:12px;border:1.5px solid #e5e7eb"></div>
      <div class="mt-2" style="font-size:.78rem;color:#9ca3af">
        <i class="bi bi-info-circle me-1"></i>Mỗi màu = 1 nhóm cluster
      </div>
    </div>
  </div>
</div>

<div class="modal-custom" id="assign-modal">
  <div class="modal-box">
    <h5><i class="bi bi-person-check text-success me-2"></i>Phân công nhóm <span id="modal-group-num"></span></h5>
    <form method="POST" action="index.php?page=coordinator_cluster&threshold=<?= $threshold ?>">
      <input type="hidden" name="act" value="assign_cluster">
      <div id="modal-order-ids"></div>

      <div class="mb-3">
        <label class="form-label">Tổng khối lượng</label>
        <div id="modal-weight" style="font-weight:700;color:var(--navy);font-size:1rem"></div>
      </div>

      <div class="mb-3">
        <label class="form-label">Tài xế <span class="text-danger">*</span></label>
        <select name="driver_id" class="form-select" required>
          <option value="">-- Chọn tài xế --</option>
          <?php foreach($drivers as $d): ?>
            <option value="<?= $d['id'] ?>">
              <?= htmlspecialchars($d['full_name']) ?> — <?= $d['phone'] ?>
              <?= $d['active_orders']>0 ? ' 🟡 Đang có '.$d['active_orders'].' đơn' : ' 🟢 Rảnh' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Phương tiện <span class="text-danger">*</span></label>
        <select name="vehicle_id" id="modal-vehicle" class="form-select" required>
          <option value="">-- Chọn xe --</option>
          <?php foreach($vehicles as $v): ?>
            <option value="<?= $v['id'] ?>" data-max="<?= $v['max_weight'] ?>">
              <?= htmlspecialchars($v['license_plate']) ?> — <?= htmlspecialchars($v['type_name']) ?>
              (≤<?= number_format($v['max_weight']) ?>kg)
            </option>
          <?php endforeach; ?>
        </select>
        <div id="overload-warning" class="alert alert-danger mt-2 mb-0" style="display:none;font-size:.82rem">
          <i class="bi bi-exclamation-triangle me-1"></i> Xe này không đủ tải trọng!
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Ghi chú</label>
        <textarea name="note" class="form-control" rows="2" placeholder="Ghi chú phân công..."></textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn-green"><i class="bi bi-check-lg"></i> Xác nhận phân công</button>
        <button type="button" class="btn-navy" onclick="document.getElementById('assign-modal').classList.remove('show')">Hủy</button>
      </div>
    </form>
  </div>
</div>

<?php
$content = ob_get_clean();
$cluster_colors_json = json_encode($cluster_colors);
$clusters_json = json_encode(array_map(fn($c) => array_map(fn($o) => [
    'id'      => $o['id'],
    'lat'     => $o['delivery_lat'],
    'lng'     => $o['delivery_lng'],
    'label'   => '#'.$o['id'].' '.$o['cargo_name'],
    'weight'  => $o['cargo_weight'],
    'fee'     => $o['estimated_fee'],
], $c), $clusters));

ob_start(); ?>
<script>
window.addEventListener("load", function(){
  var cmap = L.map("cluster-map").setView([21.028, 105.834], 10);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(cmap);

  var colors   = <?= $cluster_colors_json ?>;
  var clusters = <?= $clusters_json ?>;
  var allLatLngs = [];

  clusters.forEach(function(cluster, ci){
    var color = colors[ci % colors.length];
    var latlngs = [];

    cluster.forEach(function(o){
      var ic = L.divIcon({
        html: "<div style='background:"+color+";width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)'></div>",
        iconSize:[14,14], iconAnchor:[7,7]
      });
      L.marker([o.lat, o.lng], {icon:ic}).addTo(cmap)
        .bindPopup("<strong>"+o.label+"</strong><br>"+o.weight+"kg · "+Number(o.fee).toLocaleString("vi-VN")+"đ");
      latlngs.push([o.lat, o.lng]);
      allLatLngs.push([o.lat, o.lng]);
    });

    if(latlngs.length > 1){
      L.polyline(latlngs, {color:color, weight:2, dashArray:"6 4", opacity:.6}).addTo(cmap);
    }
  });

  if(allLatLngs.length > 0){
    cmap.fitBounds(allLatLngs, {padding:[30,30]});
  }
});

var _totalWeight = 0;

function openAssign(orderIds, groupNum, totalWeight){
  _totalWeight = totalWeight;
  document.getElementById("modal-group-num").textContent = groupNum;
  document.getElementById("modal-weight").textContent = totalWeight.toFixed(1) + " kg";

  var container = document.getElementById("modal-order-ids");
  container.innerHTML = "";

  orderIds.forEach(function(id){
    var inp = document.createElement("input");
    inp.type  = "hidden";
    inp.name  = "order_ids[]";
    inp.value = id;
    container.appendChild(inp);
  });

  document.getElementById("assign-modal").classList.add("show");
  checkOverload();
}

document.addEventListener("DOMContentLoaded", function(){
  var modal   = document.getElementById("assign-modal");
  var vehicle = document.getElementById("modal-vehicle");

  if(modal){
    modal.addEventListener("click", function(e){
      if(e.target === this) this.classList.remove("show");
    });
  }

  if(vehicle){
    vehicle.addEventListener("change", checkOverload);
  }
});

function checkOverload(){
  var sel  = document.getElementById("modal-vehicle");
  var warn = document.getElementById("overload-warning");
  if(!sel || !warn) return;

  var opt = sel.options[sel.selectedIndex];
  if(!opt || !opt.dataset.max){
    warn.style.display = "none";
    return;
  }

  warn.style.display = _totalWeight > parseFloat(opt.dataset.max) ? "block" : "none";
}
</script>
<?php $extra_js = ob_get_clean();

include "app/views/layouts/coordinator.php";