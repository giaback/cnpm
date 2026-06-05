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
        <div class="col-sm-6"><h1><i class="fas fa-building text-primary"></i> Quản lý Phòng Ban</h1></div>
        <div class="col-sm-6 text-right">
          <button class="btn btn-primary" onclick="openModal('add')">
            <i class="fas fa-plus-circle"></i> Thêm Phòng Ban
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card shadow">
        <div class="card-body">
          <table id="tblPhongBan" class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-light text-center">
                <th width="60">STT</th>
                <th>Mã Phòng</th>
                <th>Tên Phòng Ban</th>
                <th>Mô Tả</th>
                <th>Ngày Tạo</th>
                <th width="130">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="tbody-phongban">
              <!-- AJAX load -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Thêm/Sửa Phòng Ban -->
<div class="modal fade" id="modalPhongBan" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitle"><i class="fas fa-building"></i> Thêm Phòng Ban</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form id="formPhongBan">
        <div class="modal-body">
          <input type="hidden" id="edit_id" name="id">
          <input type="hidden" id="form_action" name="action" value="add">
          <div class="form-group">
            <label>Mã Phòng <span class="text-danger">*</span></label>
            <input type="text" id="ma_phong" name="ma_phong" class="form-control" placeholder="VD: PB006" required>
          </div>
          <div class="form-group">
            <label>Tên Phòng Ban <span class="text-danger">*</span></label>
            <input type="text" id="ten_phong" name="ten_phong" class="form-control" placeholder="VD: Phòng Marketing" required>
          </div>
          <div class="form-group">
            <label>Mô Tả</label>
            <textarea id="mo_ta" name="mo_ta" class="form-control" rows="3" placeholder="Mô tả chức năng phòng ban..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary" id="btnSubmit"><i class="fas fa-save"></i> Lưu</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
$(function() {
  loadData();

  // Submit form AJAX
  $('#formPhongBan').on('submit', function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    $.ajax({
      url: 'api.php',
      type: 'POST',
      data: formData,
      dataType: 'json',
      beforeSend: function() { $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang xử lý...'); },
      success: function(res) {
        if (res.success) {
          $('#modalPhongBan').modal('hide');
          toastr.success(res.message);
          loadData();
        } else {
          toastr.error(res.message);
        }
      },
      error: function() { toastr.error('Lỗi kết nối máy chủ!'); },
      complete: function() { $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save"></i> Lưu'); }
    });
  });
});

function loadData() {
  $.ajax({
    url: 'api.php',
    type: 'POST',
    data: { action: 'list' },
    dataType: 'json',
    success: function(res) {
      if (res.success) {
        var html = '';
        if (res.data.length === 0) {
          html = '<tr><td colspan="6" class="text-center text-muted p-4">Chưa có phòng ban nào.</td></tr>';
        } else {
          $.each(res.data, function(i, pb) {
            html += '<tr>' +
              '<td class="text-center">' + (i+1) + '</td>' +
              '<td class="text-center"><b>' + escHtml(pb.ma_phong) + '</b></td>' +
              '<td>' + escHtml(pb.ten_phong) + '</td>' +
              '<td><small>' + escHtml(pb.mo_ta || '---') + '</small></td>' +
              '<td class="text-center">' + (pb.ngay_tao ? pb.ngay_tao.substring(0,10) : '') + '</td>' +
              '<td class="text-center">' +
                '<button class="btn btn-info btn-sm mr-1" onclick="openModal(\'edit\',' + pb.id + ')" title="Sửa"><i class="fas fa-edit"></i></button>' +
                '<button class="btn btn-danger btn-sm" onclick="xoaPhongBan(' + pb.id + ',\'' + escHtml(pb.ten_phong) + '\')" title="Xóa"><i class="fas fa-trash"></i></button>' +
              '</td></tr>';
          });
        }
        // Destroy old DataTable, re-render
        if ($.fn.DataTable.isDataTable('#tblPhongBan')) {
          $('#tblPhongBan').DataTable().destroy();
        }
        $('#tbody-phongban').html(html);
        $('#tblPhongBan').DataTable({ "order": [] });
      }
    }
  });
}

function openModal(mode, id) {
  $('#formPhongBan')[0].reset();
  if (mode === 'add') {
    $('#modalTitle').html('<i class="fas fa-plus-circle"></i> Thêm Phòng Ban');
    $('#form_action').val('add');
    $('#ma_phong').prop('readonly', false);
    $('#edit_id').val('');
    $('#modalPhongBan').modal('show');
  } else {
    $('#modalTitle').html('<i class="fas fa-edit"></i> Sửa Phòng Ban');
    $('#form_action').val('edit');
    $('#ma_phong').prop('readonly', true);
    $.post('api.php', { action: 'get', id: id }, function(res) {
      if (res.success) {
        $('#edit_id').val(res.data.id);
        $('#ma_phong').val(res.data.ma_phong);
        $('#ten_phong').val(res.data.ten_phong);
        $('#mo_ta').val(res.data.mo_ta);
        $('#modalPhongBan').modal('show');
      }
    }, 'json');
  }
}

function xoaPhongBan(id, ten) {
  Swal.fire({
    title: 'Xác nhận xóa?',
    html: 'Bạn có chắc muốn xóa phòng ban <b>' + ten + '</b>?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonText: 'Hủy',
    confirmButtonText: 'Xóa'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'delete', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadData(); }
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
