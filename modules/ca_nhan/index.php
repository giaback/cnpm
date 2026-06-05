<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../../login.php"); exit(); }
require_once '../../config/database.php';

$stmt = $pdo->prepare("SELECT tk.*, nv.ho_ten, nv.ma_nv, nv.email as nv_email, nv.so_dien_thoai, nv.gioi_tinh, pb.ten_phong, cv.ten_chuc_vu
                       FROM tai_khoan tk 
                       LEFT JOIN nhan_vien nv ON tk.nhan_vien_id = nv.id 
                       LEFT JOIN phong_ban pb ON nv.phong_ban_id = pb.id
                       LEFT JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id
                       WHERE tk.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><i class="fas fa-user-cog text-primary"></i> Thiết lập tài khoản</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Thông tin cá nhân -->
        <div class="col-md-4">
          <div class="card card-primary card-outline shadow">
            <div class="card-body box-profile">
              <div class="text-center">
                <img class="profile-user-img img-fluid img-circle elevation-2" src="../../dist/img/avatar5.png" alt="User" style="width:100px;height:100px;">
              </div>
              <h3 class="profile-username text-center mt-2"><?= htmlspecialchars($user['ho_ten'] ?? 'Chưa liên kết') ?></h3>
              <p class="text-muted text-center">
                <?php if ($user['ma_nv']): ?>
                  Mã NV: <?= $user['ma_nv'] ?>
                <?php else: ?>
                  <span class="text-warning">Chưa liên kết nhân viên</span>
                <?php endif; ?>
              </p>
              <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item"><b>Quyền hạn</b> 
                  <span class="float-right badge badge-<?= $user['quyen']=='admin'?'danger':'secondary' ?>"><?= $user['quyen'] ?></span>
                </li>
                <?php if ($user['ten_phong']): ?>
                <li class="list-group-item"><b>Phòng ban</b> <span class="float-right"><?= htmlspecialchars($user['ten_phong']) ?></span></li>
                <?php endif; ?>
                <?php if ($user['ten_chuc_vu']): ?>
                <li class="list-group-item"><b>Chức vụ</b> <span class="float-right"><?= htmlspecialchars($user['ten_chuc_vu']) ?></span></li>
                <?php endif; ?>
                <?php if ($user['so_dien_thoai']): ?>
                <li class="list-group-item"><b>SĐT</b> <span class="float-right"><?= htmlspecialchars($user['so_dien_thoai']) ?></span></li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>

        <!-- Đổi mật khẩu -->
        <div class="col-md-8">
          <div class="card shadow">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-key"></i> Đổi mật khẩu & Email</h3></div>
            <div class="card-body">
              <form id="formCapNhat">
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Email đăng nhập</label>
                  <div class="col-sm-9">
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                  </div>
                </div>
                <hr>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Mật khẩu mới</label>
                  <div class="col-sm-9">
                    <input type="password" name="new_pass" class="form-control" placeholder="Để trống nếu không muốn đổi">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Xác nhận mật khẩu</label>
                  <div class="col-sm-9">
                    <input type="password" name="confirm_pass" class="form-control" placeholder="Nhập lại mật khẩu mới">
                  </div>
                </div>
                <div class="form-group row text-right">
                  <div class="offset-sm-3 col-sm-9">
                    <button type="submit" class="btn btn-danger" id="btnCapNhat"><i class="fas fa-save"></i> Cập nhật</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
$(function() {
  $('#formCapNhat').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
      url: 'xuly_capnhat.php', type: 'POST',
      data: $(this).serialize(), dataType: 'json',
      beforeSend: function() { $('#btnCapNhat').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>'); },
      success: function(res) {
        if (res.success) { toastr.success(res.message); }
        else { toastr.error(res.message); }
      },
      error: function() { toastr.error('Lỗi kết nối!'); },
      complete: function() { $('#btnCapNhat').prop('disabled', false).html('<i class="fas fa-save"></i> Cập nhật'); }
    });
  });
});
</script>
