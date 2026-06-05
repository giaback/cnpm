<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$phongBans = $pdo->query("SELECT * FROM phong_ban ORDER BY ten_phong")->fetchAll();
$chucVus = $pdo->query("SELECT * FROM chuc_vu ORDER BY ten_chuc_vu")->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1><i class="fas fa-user-plus text-primary"></i> Thêm Nhân Viên Mới</h1></div>
        <div class="col-sm-6 text-right">
          <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary shadow">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle"></i> Nhập thông tin nhân viên</h3></div>
        <form id="formThemNV" enctype="multipart/form-data">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Mã nhân viên <span class="text-danger">*</span></label>
                <input type="text" name="ma_nv" class="form-control" placeholder="VD: NV006" required>
              </div>
              <div class="col-md-4 form-group">
                <label>Họ và Tên <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control" placeholder="Nhập họ và tên" required>
              </div>
              <div class="col-md-4 form-group">
                <label>Giới tính</label>
                <select name="gioi_tinh" class="form-control">
                  <option value="Nam">Nam</option>
                  <option value="Nữ">Nữ</option>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control">
              </div>
              <div class="col-md-4 form-group">
                <label>Số điện thoại</label>
                <input type="text" name="so_dien_thoai" class="form-control" placeholder="0901234567">
              </div>
              <div class="col-md-4 form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@company.com">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 form-group">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control" placeholder="Nhập địa chỉ">
              </div>
              <div class="col-md-3 form-group">
                <label>Ngày vào làm</label>
                <input type="date" name="ngay_vao_lam" class="form-control">
              </div>
              <div class="col-md-3 form-group">
                <label>Ảnh đại diện</label>
                <input type="file" name="anh_dai_dien" class="form-control-file" accept="image/*">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 form-group">
                <label>Phòng ban <span class="text-danger">*</span></label>
                <select name="phong_ban_id" class="form-control select2" required>
                  <option value="">-- Chọn phòng ban --</option>
                  <?php foreach ($phongBans as $pb): ?>
                    <option value="<?= $pb['id'] ?>"><?= htmlspecialchars($pb['ten_phong']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6 form-group">
                <label>Chức vụ <span class="text-danger">*</span></label>
                <select name="chuc_vu_id" class="form-control select2" required>
                  <option value="">-- Chọn chức vụ --</option>
                  <?php foreach ($chucVus as $cv): ?>
                    <option value="<?= $cv['id'] ?>"><?= htmlspecialchars($cv['ten_chuc_vu']) ?> (<?= number_format($cv['muc_luong']) ?> VNĐ)</option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="card-footer text-right">
            <a href="index.php" class="btn btn-default mr-2">Hủy</a>
            <button type="submit" class="btn btn-primary" id="btnSubmit"><i class="fas fa-save"></i> Lưu thông tin</button>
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

  $('#formThemNV').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('action', 'add');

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
      complete: function() { $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save"></i> Lưu thông tin'); }
    });
  });
});
</script>
