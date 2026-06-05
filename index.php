<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'config/database.php';
require_once 'config/helpers.php';

$isAdmin = is_admin();


$countNV = $pdo->query("SELECT COUNT(*) FROM nhan_vien WHERE trang_thai = 'Đang làm việc'")->fetchColumn();
$countPB = $pdo->query("SELECT COUNT(*) FROM phong_ban")->fetchColumn();

if ($isAdmin) {
    $countUngCho = $pdo->query("SELECT COUNT(*) FROM ung_luong WHERE trang_thai = 'Chờ duyệt'")->fetchColumn();
    $countNghi = $pdo->query("SELECT COUNT(*) FROM nhan_vien WHERE trang_thai = 'Đã nghỉ việc'")->fetchColumn();

   
    $chartPB = $pdo->query("SELECT pb.ten_phong, COUNT(nv.id) as so_nv 
                             FROM phong_ban pb 
                             LEFT JOIN nhan_vien nv ON pb.id = nv.phong_ban_id AND nv.trang_thai = 'Đang làm việc'
                             GROUP BY pb.id, pb.ten_phong 
                             ORDER BY so_nv DESC")->fetchAll();

    
    $chartCV = $pdo->query("SELECT cv.ten_chuc_vu, COUNT(nv.id) as so_nv 
                             FROM chuc_vu cv 
                             LEFT JOIN nhan_vien nv ON cv.id = nv.chuc_vu_id AND nv.trang_thai = 'Đang làm việc'
                             GROUP BY cv.id, cv.ten_chuc_vu 
                             ORDER BY so_nv DESC")->fetchAll();

    
    $ungGanNhat = $pdo->query("SELECT ul.*, nv.ho_ten 
                                FROM ung_luong ul 
                                JOIN nhan_vien nv ON ul.nhan_vien_id = nv.id 
                                ORDER BY ul.ngay_ung DESC LIMIT 5")->fetchAll();
} else {
    
    $nv_id = current_nhanvien_id();
    $stmtUng = $pdo->prepare("SELECT COUNT(*) FROM ung_luong WHERE nhan_vien_id = ? AND trang_thai = 'Chờ duyệt'");
    $stmtUng->execute([$nv_id]);
    $countUngCho = $stmtUng->fetchColumn();

    
    $stmtUngList = $pdo->prepare("SELECT ul.*, nv.ho_ten 
                                   FROM ung_luong ul 
                                   JOIN nhan_vien nv ON ul.nhan_vien_id = nv.id 
                                   WHERE ul.nhan_vien_id = ?
                                   ORDER BY ul.ngay_ung DESC LIMIT 5");
    $stmtUngList->execute([$nv_id]);
    $ungGanNhat = $stmtUngList->fetchAll();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 style="font-weight: 700;"><i class="fas fa-tachometer-alt text-primary"></i> Dashboard</h1>
        </div>
        <div class="col-sm-6 text-right">
          <small class="text-muted"><i class="fas fa-clock"></i> <?= date('d/m/Y H:i') ?></small>
        </div>
      </div>
      <?php if (isset($_GET['err']) && $_GET['err'] === 'forbidden'): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-exclamation-triangle"></i> <strong>Truy cập bị từ chối!</strong> Bạn không có quyền truy cập trang đó.
      </div>
      <?php endif; ?>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <?php if (!$isAdmin): ?>
      <!-- ═══ DASHBOARD NHÂN VIÊN ═══ -->
      <div class="row">
        <div class="col-lg-4 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="inner">
              <h3><?= htmlspecialchars($_SESSION['ho_ten'] ?? 'N/A') ?></h3>
              <p>Xin chào!</p>
            </div>
            <div class="icon"><i class="fas fa-user"></i></div>
            <a href="/quanly_nhansu/modules/ca_nhan/index.php" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem thông tin <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        
        <div class="col-lg-4 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div class="inner">
              <h3><?= $countUngCho ?></h3>
              <p>Phiếu ứng chờ duyệt</p>
            </div>
            <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
            <a href="/quanly_nhansu/modules/ung_luong/index.php" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem chi tiết <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-4 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
            <div class="inner">
              <h3><?= $countNV ?></h3>
              <p>Đồng nghiệp</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <span class="small-box-footer" style="color:rgba(255,255,255,0.5);">&nbsp;</span>
          </div>
        </div>
      </div>

      <?php else: ?>
      <!-- ═══ DASHBOARD ADMIN ═══ -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="inner">
              <h3><?= $countNV ?></h3>
              <p>Nhân viên đang làm</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="/quanly_nhansu/modules/nhan_vien/index.php" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem chi tiết <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        
        <div class="col-lg-3 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
            <div class="inner">
              <h3><?= $countPB ?></h3>
              <p>Phòng ban</p>
            </div>
            <div class="icon"><i class="fas fa-building"></i></div>
            <a href="/quanly_nhansu/modules/phong_ban/index.php" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem chi tiết <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div class="inner">
              <h3><?= $countUngCho ?></h3>
              <p>Phiếu ứng chờ duyệt</p>
            </div>
            <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
            <a href="/quanly_nhansu/modules/ung_luong/index.php" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem chi tiết <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
            <div class="inner">
              <h3><?= $countNghi ?></h3>
              <p>Nhân viên nghỉ việc</p>
            </div>
            <div class="icon"><i class="fas fa-user-slash"></i></div>
            <a href="/quanly_nhansu/modules/nhan_vien/index.php?status=nghi" class="small-box-footer" style="color:rgba(255,255,255,0.8);">
              Xem chi tiết <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Biểu đồ (Admin Only) -->
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="card-title"><i class="fas fa-chart-pie text-primary"></i> Nhân viên theo Phòng ban</h3>
            </div>
            <div class="card-body">
              <canvas id="chartPhongBan" style="max-height:300px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="card-title"><i class="fas fa-chart-bar text-success"></i> Nhân viên theo Chức vụ</h3>
            </div>
            <div class="card-body">
              <canvas id="chartChucVu" style="max-height:300px;"></canvas>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- Bảng phiếu ứng lương gần nhất (chung) -->
      <div class="row">
        <div class="col-md-12">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="card-title"><i class="fas fa-clock text-warning"></i> 
                <?= $isAdmin ? '5 phiếu ứng lương gần nhất' : 'Phiếu ứng lương của tôi' ?>
              </h3>
              <a href="/quanly_nhansu/modules/ung_luong/index.php" class="btn btn-sm btn-outline-primary float-right">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
              <table class="table table-hover mb-0">
                <thead>
                  <tr class="bg-light">
                    <th>Nhân viên</th>
                    <th>Số tiền</th>
                    <th>Ngày ứng</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($ungGanNhat)): ?>
                    <tr><td colspan="5" class="text-center text-muted p-3">Chưa có phiếu ứng lương.</td></tr>
                  <?php else: ?>
                    <?php foreach ($ungGanNhat as $u): ?>
                      <tr>
                        <td><b><?= htmlspecialchars($u['ho_ten']) ?></b></td>
                        <td class="text-danger"><b><?= number_format($u['so_tien_ung']) ?></b> VNĐ</td>
                        <td><?= date('d/m/Y H:i', strtotime($u['ngay_ung'])) ?></td>
                        <td>
                          <?php 
                            $badgeClass = 'badge-warning';
                            if ($u['trang_thai'] == 'Đã duyệt') $badgeClass = 'badge-success';
                            if ($u['trang_thai'] == 'Từ chối') $badgeClass = 'badge-danger';
                          ?>
                          <span class="badge <?= $badgeClass ?>"><?= $u['trang_thai'] ?></span>
                        </td>
                        <td><small><?= htmlspecialchars($u['ghi_chu'] ?? '') ?></small></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>

<?php if ($isAdmin): ?>
<!-- Chart.js (Admin Only) -->
<script src="/quanly_nhansu/plugins/chart.js/Chart.min.js"></script>
<script>

var ctxPB = document.getElementById('chartPhongBan').getContext('2d');
new Chart(ctxPB, {
  type: 'doughnut',
  data: {
    labels: [<?php echo implode(',', array_map(function($r) { return "'" . addslashes($r['ten_phong']) . "'"; }, $chartPB)); ?>],
    datasets: [{
      data: [<?php echo implode(',', array_column($chartPB, 'so_nv')); ?>],
      backgroundColor: ['#667eea','#11998e','#f093fb','#fa709a','#fee140','#43e97b','#f7971e','#a18cd1'],
      borderWidth: 2,
      borderColor: '#fff'
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } },
    animation: { animateRotate: true, animateScale: true }
  }
});


var ctxCV = document.getElementById('chartChucVu').getContext('2d');
new Chart(ctxCV, {
  type: 'bar',
  data: {
    labels: [<?php echo implode(',', array_map(function($r) { return "'" . addslashes($r['ten_chuc_vu']) . "'"; }, $chartCV)); ?>],
    datasets: [{
      label: 'Số nhân viên',
      data: [<?php echo implode(',', array_column($chartCV, 'so_nv')); ?>],
      backgroundColor: ['rgba(102,126,234,0.8)','rgba(17,153,142,0.8)','rgba(240,147,251,0.8)','rgba(250,112,154,0.8)','rgba(254,225,64,0.8)','rgba(67,233,123,0.8)'],
      borderColor: ['#667eea','#11998e','#f093fb','#fa709a','#fee140','#43e97b'],
      borderWidth: 2,
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    legend: { display: false },
    scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }] }
  }
});
</script>
<?php endif; ?>
