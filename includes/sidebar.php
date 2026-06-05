<?php

$current_uri = $_SERVER['REQUEST_URI'] ?? '';
function is_active($path) {
    global $current_uri;
    return (strpos($current_uri, $path) !== false) ? 'active' : '';
}


require_once __DIR__ . '/../config/helpers.php';
init_session();
$sidebar_name = $_SESSION['ho_ten'] ?? $_SESSION['user_email'] ?? 'Người dùng';
$sidebar_role = $_SESSION['quyen'] ?? 'nhan_vien';
$sidebar_avatar = $_SESSION['anh_dai_dien'] ?? 'avatar5.png';
$_is_admin = ($sidebar_role === 'admin');
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/quanly_nhansu/index.php" class="brand-link text-center" style="padding: 15px 10px;">
    <i class="fas fa-users-cog text-info" style="font-size: 1.4rem;"></i>
    <span class="brand-text font-weight-bold ml-2" style="font-size: 1.1rem;">QUẢN LÝ NHÂN SỰ</span>
  </a>

  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <a href="/quanly_nhansu/modules/ca_nhan/index.php">
          <img src="/quanly_nhansu/dist/img/<?= htmlspecialchars($sidebar_avatar) ?>" onerror="this.src='/quanly_nhansu/dist/img/avatar5.png'" class="img-circle elevation-2" alt="User" style="width:35px;height:35px;object-fit:cover;">
        </a>
      </div>
      <div class="info">
        <a href="/quanly_nhansu/modules/ca_nhan/index.php" class="d-block" style="font-size:0.85rem;">
          <?= htmlspecialchars($sidebar_name) ?>
        </a>
        <small>
          <?php if ($_is_admin): ?>
            <span class="badge badge-danger" style="font-size:0.65rem;"><i class="fas fa-crown"></i> Admin</span>
          <?php else: ?>
            <span class="badge badge-secondary" style="font-size:0.65rem;"><i class="fas fa-user"></i> Nhân viên</span>
          <?php endif; ?>
        </small>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
        
        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">TỔNG QUAN</li>
        
        <li class="nav-item">
          <a href="/quanly_nhansu/index.php" class="nav-link <?= is_active('/quanly_nhansu/index.php') && !is_active('/modules/') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if ($_is_admin): ?>
        <!-- ═══ ADMIN ONLY ═══ -->
        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">QUẢN LÝ <span class="badge badge-danger ml-1" style="font-size:0.55rem;">ADMIN</span></li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/nhan_vien/index.php" class="nav-link <?= is_active('/nhan_vien/') && !is_active('status=nghi') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users"></i>
            <p>Nhân viên</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/phong_ban/index.php" class="nav-link <?= is_active('/phong_ban/') ?>">
            <i class="nav-icon fas fa-building"></i>
            <p>Phòng ban</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/tai_khoan/index.php" class="nav-link <?= is_active('/tai_khoan/') ?>">
            <i class="nav-icon fas fa-user-shield"></i>
            <p>Tài khoản</p>
          </a>
        </li>

        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">QUẢN LÝ LƯƠNG</li>
        
        <li class="nav-item">
          <a href="/quanly_nhansu/modules/chuc_vu/index.php" class="nav-link <?= is_active('/chuc_vu/') ?>">
            <i class="nav-icon fas fa-money-check-alt"></i>
            <p>Chức vụ & Lương</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/ung_luong/index.php" class="nav-link <?= is_active('/ung_luong/') ?>">
            <i class="nav-icon fas fa-hand-holding-usd"></i>
            <p>Ứng lương</p>
          </a>
        </li>

        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">KHÁC</li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/nhan_vien/index.php?status=nghi" class="nav-link <?= is_active('status=nghi') ?>">
            <i class="nav-icon fas fa-user-slash text-danger"></i>
            <p class="text-danger">NV nghỉ việc</p>
          </a>
        </li>

        <?php else: ?>
        <!-- ═══ NHÂN VIÊN ═══ -->
        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">CÁ NHÂN</li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/ung_luong/index.php" class="nav-link <?= is_active('/ung_luong/') ?>">
            <i class="nav-icon fas fa-hand-holding-usd"></i>
            <p>Ứng lương</p>
          </a>
        </li>

        <?php endif; ?>

        <!-- CHUNG CHO TẤT CẢ -->
        <li class="nav-header" style="font-size:0.7rem;letter-spacing:1px;">TÀI KHOẢN</li>

        <li class="nav-item">
          <a href="/quanly_nhansu/modules/ca_nhan/index.php" class="nav-link <?= is_active('/ca_nhan/') ?>">
            <i class="nav-icon fas fa-user-cog"></i>
            <p>Thông tin cá nhân</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>