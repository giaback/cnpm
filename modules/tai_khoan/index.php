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
        <div class="col-sm-6"><h1><i class="fas fa-user-shield text-warning"></i> Quản lý Tài Khoản</h1></div>
        <div class="col-sm-6 text-right">
          <button class="btn btn-primary" onclick="openModalTK('add')">
            <i class="fas fa-plus-circle"></i> Tạo Tài Khoản
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card shadow">
        <div class="card-body">
          <table id="tblTaiKhoan" class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-light text-center">
                <th width="50">STT</th>
                <th>Email</th>
                <th>Nhân Viên Liên Kết</th>
                <th>Mã NV</th>
                <th>Quyền Hạn</th>
                <th>Ngày Tạo</th>
                <th width="130">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="tbody-taikhoan"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Tạo/Sửa Tài Khoản -->
<div class="modal fade" id="modalTaiKhoan" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitleTK"><i class="fas fa-user-plus"></i> Tạo Tài Khoản</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form id="formTaiKhoan">
        <div class="modal-body">
          <input type="hidden" id="tk_id" name="id">
          <input type="hidden" id="tk_action" name="action" value="add">
          <div class="form-group">
            <label>Email đăng nhập <span class="text-danger">*</span></label>
            <input type="email" id="tk_email" name="email" class="form-control" required>
          </div>
          <div class="form-group" id="group_matkhau">
            <label>Mật khẩu <span class="text-danger">*</span></label>
            <input type="password" id="tk_matkhau" name="mat_khau" class="form-control" placeholder="Tối thiểu 6 ký tự">
          </div>
          <div class="form-group" id="group_matkhau_moi" style="display:none;">
            <label>Mật khẩu mới (để trống nếu không đổi)</label>
            <input type="password" id="tk_matkhau_moi" name="mat_khau_moi" class="form-control" placeholder="Nhập mật khẩu mới">
          </div>
          <div class="form-group">
            <label>Liên kết Nhân viên</label>
            <select id="tk_nhanvien" name="nhan_vien_id" class="form-control">
              <option value="">-- Không liên kết --</option>
            </select>
          </div>
          <div class="form-group">
            <label>Quyền hạn</label>
            <select id="tk_quyen" name="quyen" class="form-control">
              <option value="admin">Admin</option>
              <option value="nhan_vien">Nhân viên</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitTK"><i class="fas fa-save"></i> Lưu</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
$(function() {
  loadTaiKhoan();

  $('#formTaiKhoan').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
      url: 'api.php', type: 'POST', data: $(this).serialize(), dataType: 'json',
      beforeSend: function() { $('#btnSubmitTK').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>'); },
      success: function(res) {
        if (res.success) { $('#modalTaiKhoan').modal('hide'); toastr.success(res.message); loadTaiKhoan(); }
        else { toastr.error(res.message); }
      },
      error: function() { toastr.error('Lỗi kết nối!'); },
      complete: function() { $('#btnSubmitTK').prop('disabled', false).html('<i class="fas fa-save"></i> Lưu'); }
    });
  });
});

function loadTaiKhoan() {
  $.post('api.php', { action: 'list' }, function(res) {
    if (res.success) {
      var html = '';
      $.each(res.data, function(i, tk) {
        var quyenBadge = tk.quyen === 'admin' ? '<span class="badge badge-danger">Admin</span>' : '<span class="badge badge-secondary">Nhân viên</span>';
        html += '<tr>' +
          '<td class="text-center">' + (i+1) + '</td>' +
          '<td>' + escHtml(tk.email) + '</td>' +
          '<td>' + escHtml(tk.ho_ten || '---') + '</td>' +
          '<td class="text-center"><b>' + escHtml(tk.ma_nv || '---') + '</b></td>' +
          '<td class="text-center">' + quyenBadge + '</td>' +
          '<td class="text-center">' + (tk.ngay_tao ? tk.ngay_tao.substring(0,10) : '') + '</td>' +
          '<td class="text-center">' +
            '<button class="btn btn-info btn-sm mr-1" onclick="openModalTK(\'edit\',' + tk.id + ')" title="Sửa"><i class="fas fa-edit"></i></button>' +
            '<button class="btn btn-danger btn-sm" onclick="xoaTaiKhoan(' + tk.id + ',\'' + escHtml(tk.email) + '\')" title="Xóa"><i class="fas fa-trash"></i></button>' +
          '</td></tr>';
      });
      if ($.fn.DataTable.isDataTable('#tblTaiKhoan')) { $('#tblTaiKhoan').DataTable().destroy(); }
      $('#tbody-taikhoan').html(html || '<tr><td colspan="7" class="text-center text-muted p-4">Chưa có tài khoản.</td></tr>');
      $('#tblTaiKhoan').DataTable({ "order": [] });
    }
  }, 'json');
}

function loadAvailableNV(exclude_tk_id, selected_nv_id) {
  $.post('api.php', { action: 'get_available_nv', exclude_tk_id: exclude_tk_id || 0 }, function(res) {
    var html = '<option value="">-- Không liên kết --</option>';
    if (res.success) {
      $.each(res.data, function(i, nv) {
        var sel = (nv.id == selected_nv_id) ? 'selected' : '';
        html += '<option value="' + nv.id + '" ' + sel + '>' + escHtml(nv.ma_nv) + ' - ' + escHtml(nv.ho_ten) + '</option>';
      });
    }
    $('#tk_nhanvien').html(html);
  }, 'json');
}

function openModalTK(mode, id) {
  $('#formTaiKhoan')[0].reset();
  if (mode === 'add') {
    $('#modalTitleTK').html('<i class="fas fa-user-plus"></i> Tạo Tài Khoản');
    $('#tk_action').val('add');
    $('#group_matkhau').show();
    $('#group_matkhau_moi').hide();
    $('#tk_matkhau').prop('required', true);
    $('#tk_id').val('');
    loadAvailableNV(0, 0);
    $('#modalTaiKhoan').modal('show');
  } else {
    $('#modalTitleTK').html('<i class="fas fa-edit"></i> Sửa Tài Khoản');
    $('#tk_action').val('edit');
    $('#group_matkhau').hide();
    $('#group_matkhau_moi').show();
    $('#tk_matkhau').prop('required', false);
    $.post('api.php', { action: 'get', id: id }, function(res) {
      if (res.success) {
        $('#tk_id').val(res.data.id);
        $('#tk_email').val(res.data.email);
        $('#tk_quyen').val(res.data.quyen);
        loadAvailableNV(res.data.id, res.data.nhan_vien_id);
        $('#modalTaiKhoan').modal('show');
      }
    }, 'json');
  }
}

function xoaTaiKhoan(id, email) {
  Swal.fire({
    title: 'Xác nhận xóa?',
    html: 'Xóa tài khoản <b>' + email + '</b>?',
    icon: 'warning',
    showCancelButton: true, confirmButtonColor: '#d33',
    cancelButtonText: 'Hủy', confirmButtonText: 'Xóa'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'delete', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadTaiKhoan(); }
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
