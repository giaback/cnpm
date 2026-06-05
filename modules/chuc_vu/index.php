<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1><i class="fas fa-money-check-alt text-success"></i> Chức vụ & Mức lương</h1></div>
        <div class="col-sm-6 text-right">
          <button class="btn btn-success" onclick="openModalCV('add')">
            <i class="fas fa-plus-circle"></i> Thêm Chức Vụ
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <!-- Bảng 1: Quản lý chức vụ -->
      <div class="card card-success shadow">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-briefcase"></i> Danh sách Chức vụ & Mức lương</h3>
        </div>
        <div class="card-body">
          <table id="tblChucVu" class="table table-bordered table-hover">
            <thead>
              <tr class="bg-light text-center">
                <th width="60">STT</th>
                <th>Mã Chức Vụ</th>
                <th>Tên Chức Vụ</th>
                <th>Mức Lương Cơ Bản (VNĐ)</th>
                <th width="130">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="tbody-chucvu"></tbody>
          </table>
        </div>
      </div>

      <!-- Bảng 2: Bảng lương nhân viên -->
      <div class="card card-primary shadow mt-3">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-users"></i> Bảng lương nhân viên theo chức vụ</h3>
        </div>
        <div class="card-body">
          <table id="tblBangLuong" class="table table-striped table-hover">
            <thead>
              <tr class="bg-light text-center">
                <th width="60">STT</th>
                <th>Mã NV</th>
                <th>Họ và Tên</th>
                <th>Chức Vụ</th>
                <th>Mức Lương Đang Hưởng</th>
              </tr>
            </thead>
            <tbody id="tbody-bangluong"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Thêm/Sửa Chức Vụ -->
<div class="modal fade" id="modalChucVu" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalTitleCV"><i class="fas fa-briefcase"></i> Thêm Chức Vụ</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form id="formChucVu">
        <div class="modal-body">
          <input type="hidden" id="cv_id" name="id">
          <input type="hidden" id="cv_action" name="action" value="add">
          <div class="form-group">
            <label>Mã Chức Vụ <span class="text-danger">*</span></label>
            <input type="text" id="cv_ma" name="ma_chuc_vu" class="form-control" placeholder="VD: CV007" required>
          </div>
          <div class="form-group">
            <label>Tên Chức Vụ <span class="text-danger">*</span></label>
            <input type="text" id="cv_ten" name="ten_chuc_vu" class="form-control" placeholder="VD: Quản lý dự án" required>
          </div>
          <div class="form-group">
            <label>Mức Lương Cơ Bản (VNĐ)</label>
            <div class="input-group">
              <input type="number" id="cv_luong" name="muc_luong" class="form-control" value="0" min="0">
              <div class="input-group-append"><span class="input-group-text">VNĐ</span></div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-success" id="btnSubmitCV"><i class="fas fa-save"></i> Lưu</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
$(function() {
  loadChucVu();
  loadBangLuong();

  $('#formChucVu').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
      url: 'api.php', type: 'POST', data: $(this).serialize(), dataType: 'json',
      beforeSend: function() { $('#btnSubmitCV').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>'); },
      success: function(res) {
        if (res.success) { $('#modalChucVu').modal('hide'); toastr.success(res.message); loadChucVu(); loadBangLuong(); }
        else { toastr.error(res.message); }
      },
      error: function() { toastr.error('Lỗi kết nối!'); },
      complete: function() { $('#btnSubmitCV').prop('disabled', false).html('<i class="fas fa-save"></i> Lưu'); }
    });
  });
});

function loadChucVu() {
  $.post('api.php', { action: 'list' }, function(res) {
    if (res.success) {
      var html = '';
      $.each(res.data, function(i, cv) {
        html += '<tr>' +
          '<td class="text-center">' + (i+1) + '</td>' +
          '<td class="text-center"><b>' + escHtml(cv.ma_chuc_vu) + '</b></td>' +
          '<td>' + escHtml(cv.ten_chuc_vu) + '</td>' +
          '<td class="text-right text-primary"><b>' + Number(cv.muc_luong).toLocaleString('vi-VN') + '</b> <small>VNĐ</small></td>' +
          '<td class="text-center">' +
            '<button class="btn btn-info btn-sm mr-1" onclick="openModalCV(\'edit\',' + cv.id + ')" title="Sửa"><i class="fas fa-edit"></i></button>' +
            '<button class="btn btn-danger btn-sm" onclick="xoaChucVu(' + cv.id + ',\'' + escHtml(cv.ten_chuc_vu) + '\')" title="Xóa"><i class="fas fa-trash"></i></button>' +
          '</td></tr>';
      });
      if ($.fn.DataTable.isDataTable('#tblChucVu')) { $('#tblChucVu').DataTable().destroy(); }
      $('#tbody-chucvu').html(html || '<tr><td colspan="5" class="text-center text-muted p-4">Chưa có chức vụ.</td></tr>');
      $('#tblChucVu').DataTable({ "order": [], "paging": false });
    }
  }, 'json');
}

function loadBangLuong() {
  $.post('api.php', { action: 'get_bangluong' }, function(res) {
    if (res.success) {
      var html = '';
      $.each(res.data, function(i, nv) {
        html += '<tr>' +
          '<td class="text-center">' + (i+1) + '</td>' +
          '<td><b>' + escHtml(nv.ma_nv) + '</b></td>' +
          '<td>' + escHtml(nv.ho_ten) + '</td>' +
          '<td><span class="badge badge-info">' + escHtml(nv.ten_chuc_vu) + '</span></td>' +
          '<td class="text-right text-primary"><b>' + Number(nv.muc_luong).toLocaleString('vi-VN') + '</b> <small>VNĐ</small></td>' +
          '</tr>';
      });
      if ($.fn.DataTable.isDataTable('#tblBangLuong')) { $('#tblBangLuong').DataTable().destroy(); }
      $('#tbody-bangluong').html(html || '<tr><td colspan="5" class="text-center text-muted p-3">Chưa có nhân viên nào.</td></tr>');
      $('#tblBangLuong').DataTable({ "order": [] });
    }
  }, 'json');
}

function openModalCV(mode, id) {
  $('#formChucVu')[0].reset();
  if (mode === 'add') {
    $('#modalTitleCV').html('<i class="fas fa-plus-circle"></i> Thêm Chức Vụ');
    $('#cv_action').val('add');
    $('#cv_ma').prop('readonly', false);
    $('#cv_id').val('');
    $('#modalChucVu').modal('show');
  } else {
    $('#modalTitleCV').html('<i class="fas fa-edit"></i> Sửa Chức Vụ');
    $('#cv_action').val('edit');
    $('#cv_ma').prop('readonly', true);
    $.post('api.php', { action: 'get', id: id }, function(res) {
      if (res.success) {
        $('#cv_id').val(res.data.id);
        $('#cv_ma').val(res.data.ma_chuc_vu);
        $('#cv_ten').val(res.data.ten_chuc_vu);
        $('#cv_luong').val(res.data.muc_luong);
        $('#modalChucVu').modal('show');
      }
    }, 'json');
  }
}

function xoaChucVu(id, ten) {
  Swal.fire({
    title: 'Xác nhận xóa?',
    html: 'Bạn có chắc muốn xóa chức vụ <b>' + ten + '</b>?',
    icon: 'warning',
    showCancelButton: true, confirmButtonColor: '#d33',
    cancelButtonText: 'Hủy', confirmButtonText: 'Xóa'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'delete', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadChucVu(); loadBangLuong(); }
        else { Swal.fire('Lỗi!', res.message, 'error'); }
      }, 'json');
    }
  });
}

function escHtml(str) {
  if (!str) return '';
  var div = document.createElement('div');
  div.appendChild(document.createTextNode(str));
  return div.innerHTML;
}
</script>
