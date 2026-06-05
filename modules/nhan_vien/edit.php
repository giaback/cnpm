<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM nhan_vien WHERE id = ?");
$stmt->execute([$id]);
$nv = $stmt->fetch();
if (!$nv) { header("Location: index.php"); exit(); }

$phongBans = $pdo->query("SELECT * FROM phong_ban ORDER BY ten_phong")->fetchAll();
$chucVus = $pdo->query("SELECT * FROM chuc_vu ORDER BY ten_chuc_vu")->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1><i class="fas fa-user-edit text-info"></i> Sửa Nhân Viên: <?= htmlspecialchars($nv['ho_ten']) ?></h1></div>
        <div class="col-sm-6 text-right">
          <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-info shadow">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> Chỉnh sửa thông tin</h3></div>
        <form id="formSuaNV" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $nv['id'] ?>">
          <input type="hidden" name="anh_cu" value="<?= $nv['anh_dai_dien'] ?>">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Mã NV</label>
                <input type="text" class="form-control" value="<?= $nv['ma_nv'] ?>" readonly style="background:#f0f0f0;">
              </div>
              <div class="col-md-4 form-group">
                <label>Họ và Tên <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($nv['ho_ten']) ?>" required>
              </div>
              <div class="col-md-4 form-group">
                <label>Giới tính</label>
                <select name="gioi_tinh" class="form-control">
                  <option value="Nam" <?= $nv['gioi_tinh']=='Nam'?'selected':'' ?>>Nam</option>
                  <option value="Nữ" <?= $nv['gioi_tinh']=='Nữ'?'selected':'' ?>>Nữ</option>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control" value="<?= $nv['ngay_sinh'] ?>">
              </div>
              <div class="col-md-4 form-group">
                <label>Số điện thoại</label>
                <input type="text" name="so_dien_thoai" class="form-control" value="<?= htmlspecialchars($nv['so_dien_thoai'] ?? '') ?>">
              </div>
              <div class="col-md-4 form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($nv['email'] ?? '') ?>">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 form-group">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control" value="<?= htmlspecialchars($nv['dia_chi'] ?? '') ?>">
              </div>
              <div class="col-md-3 form-group">
                <label>Ngày vào làm</label>
                <input type="date" name="ngay_vao_lam" class="form-control" value="<?= $nv['ngay_vao_lam'] ?>">
              </div>
              <div class="col-md-3 form-group">
                <label>Trạng thái</label>
                <select name="trang_thai" class="form-control">
                  <option value="Đang làm việc" <?= $nv['trang_thai']=='Đang làm việc'?'selected':'' ?>>Đang làm việc</option>
                  <option value="Đã nghỉ việc" <?= $nv['trang_thai']=='Đã nghỉ việc'?'selected':'' ?>>Đã nghỉ việc</option>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 form-group">
                <label>Phòng ban</label>
                <select name="phong_ban_id" class="form-control select2">
                  <option value="">-- Chọn --</option>
                  <?php foreach ($phongBans as $pb): ?>
                    <option value="<?= $pb['id'] ?>" <?= $nv['phong_ban_id']==$pb['id']?'selected':'' ?>><?= htmlspecialchars($pb['ten_phong']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6 form-group">
                <label>Chức vụ</label>
                <select name="chuc_vu_id" class="form-control select2">
                  <option value="">-- Chọn --</option>
                  <?php foreach ($chucVus as $cv): ?>
                    <option value="<?= $cv['id'] ?>" <?= $nv['chuc_vu_id']==$cv['id']?'selected':'' ?>><?= htmlspecialchars($cv['ten_chuc_vu']) ?> (<?= number_format($cv['muc_luong']) ?> VNĐ)</option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group border rounded p-3 bg-light">
              <label><i class="fas fa-camera"></i> Ảnh đại diện</label><br>
              <?php
                $anh_src = (!empty($nv['anh_dai_dien'])) ? '../../dist/img/' . $nv['anh_dai_dien'] : '../../dist/img/avatar5.png';
              ?>
              <img src="<?= $anh_src ?>" onerror="this.src='../../dist/img/avatar5.png'" class="img-circle mb-2 elevation-1" style="width:80px;height:80px;object-fit:cover;"><br>
              <input type="file" name="anh_dai_dien" class="form-control-file" accept="image/*">
              <small class="text-muted">Để trống nếu không muốn thay đổi ảnh. Tối đa 2MB.</small>
            </div>
          </div>
          <div class="card-footer text-right">
            <a href="index.php" class="btn btn-default mr-2">Hủy</a>
            <button type="submit" class="btn btn-info" id="btnSubmit"><i class="fas fa-save"></i> Lưu thay đổi</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
$(function() {
  $('.select2').select2({ theme: 'bootstrap4' });

  $('#formSuaNV').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('action', 'edit');

    $.ajax({
      url: 'api.php', type: 'POST',
      data: formData,
      processData: false, contentType: false,
      dataType: 'json',
      beforeSend: function() { $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang lưu...'); },
      success: function(res) {
        if (res.success) {
          Swal.fire({ icon: 'success', title: 'Thành công!', text: res.message, timer: 1500, showConfirmButton: false })
          .then(function() { window.location.href = 'index.php'; });
        } else { toastr.error(res.message); }
      },
      error: function() { toastr.error('Lỗi kết nối máy chủ!'); },
      complete: function() { $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save"></i> Lưu thay đổi'); }
    });
  });
});
</script>
