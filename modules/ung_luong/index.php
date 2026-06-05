<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../../login.php"); exit(); }
require_once '../../config/database.php';
require_once '../../config/helpers.php';

$isAdmin = is_admin();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-hand-holding-usd text-warning"></i> 
            <?= $isAdmin ? 'Quản lý Ứng Lương' : 'Ứng Lương Của Tôi' ?>
          </h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Form tạo phiếu ứng -->
        <div class="col-md-4">
          <div class="card card-primary shadow">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Tạo phiếu ứng lương</h3></div>
            <form id="formUngLuong">
              <div class="card-body">
                <?php if ($isAdmin): ?>
                <div class="form-group">
                  <label>Chọn nhân viên <span class="text-danger">*</span></label>
                  <select id="ul_nhanvien" name="nhan_vien_id" class="form-control" required>
                    <option value="">-- Chọn nhân viên --</option>
                  </select>
                </div>
                <?php else: ?>
                <input type="hidden" id="ul_nhanvien" name="nhan_vien_id" value="">
                <div class="alert alert-info mb-3" style="font-size:0.85rem;">
                  <i class="fas fa-user"></i> Nhân viên: <b id="txt_tennv"><?= htmlspecialchars($_SESSION['ho_ten'] ?? '') ?></b>
                </div>
                <?php endif; ?>
                <div id="info_luong" class="alert alert-info" style="display:none;font-size:0.85rem;">
                  Mức lương: <b id="txt_mucluong">0</b> VNĐ<br>
                  Giới hạn ứng (2 tháng): <b id="txt_gioihan" class="text-danger">0</b> VNĐ
                </div>
                <div class="form-group">
                  <label>Số tiền ứng (VNĐ) <span class="text-danger">*</span></label>
                  <input type="number" name="so_tien_ung" class="form-control" placeholder="Nhập số tiền..." required min="1">
                </div>
                <div class="form-group">
                  <label>Ghi chú / Lý do</label>
                  <textarea name="ghi_chu" class="form-control" rows="2" placeholder="Lý do ứng lương..."></textarea>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-block" id="btnUngLuong">
                  <i class="fas fa-paper-plane"></i> Gửi phiếu ứng lương
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Lịch sử ứng lương -->
        <div class="col-md-8">
          <div class="card shadow">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-history"></i> 
                <?= $isAdmin ? 'Tất cả phiếu ứng lương' : 'Lịch sử ứng lương của tôi' ?>
              </h3>
            </div>
            <div class="card-body">
              <table id="tblUngLuong" class="table table-bordered table-hover">
                <thead>
                  <tr class="bg-light text-center">
                    <th width="50">STT</th>
                    <th>Nhân viên</th>
                    <th>Số tiền ứng</th>
                    <th>Ngày ứng</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                    <?php if ($isAdmin): ?>
                    <th width="110">Thao tác</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody id="tbody-ungluong"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
var dsNhanVien = [];
var isAdmin = <?= $isAdmin ? 'true' : 'false' ?>;

$(function() {
  loadNhanVienDropdown();
  loadUngLuong();

 
  if (isAdmin) {
    $('#ul_nhanvien').on('change', function() {
      var nvId = $(this).val();
      var nv = dsNhanVien.find(function(x) { return x.id == nvId; });
      if (nv && nv.muc_luong) {
        $('#txt_mucluong').text(Number(nv.muc_luong).toLocaleString('vi-VN'));
        $('#txt_gioihan').text(Number(nv.muc_luong * 2).toLocaleString('vi-VN'));
        $('#info_luong').show();
      } else {
        $('#info_luong').hide();
      }
    });
  }

  
  $('#formUngLuong').on('submit', function(e) {
    e.preventDefault();
    var formData = $(this).serialize() + '&action=create';
    $.ajax({
      url: 'api.php', type: 'POST', data: formData, dataType: 'json',
      beforeSend: function() { $('#btnUngLuong').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>'); },
      success: function(res) {
        if (res.success) {
          toastr.success(res.message);
          $('#formUngLuong')[0].reset();
          if (!isAdmin) {
            
            $('#ul_nhanvien').val(dsNhanVien.length > 0 ? dsNhanVien[0].id : '');
          }
          $('#info_luong').hide();
          loadUngLuong();
        } else { toastr.error(res.message); }
      },
      error: function() { toastr.error('Lỗi kết nối!'); },
      complete: function() { $('#btnUngLuong').prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Gửi phiếu ứng lương'); }
    });
  });
});

function loadNhanVienDropdown() {
  $.post('api.php', { action: 'get_nhanvien' }, function(res) {
    if (res.success) {
      dsNhanVien = res.data;
      if (isAdmin) {
        var html = '<option value="">-- Chọn nhân viên --</option>';
        $.each(res.data, function(i, nv) {
          html += '<option value="' + nv.id + '">' + escHtml(nv.ma_nv) + ' - ' + escHtml(nv.ho_ten) + '</option>';
        });
        $('#ul_nhanvien').html(html);
      } else {
        
        if (res.data.length > 0) {
          var me = res.data[0];
          $('#ul_nhanvien').val(me.id);
          $('#txt_tennv').text(me.ho_ten);
          if (me.muc_luong) {
            $('#txt_mucluong').text(Number(me.muc_luong).toLocaleString('vi-VN'));
            $('#txt_gioihan').text(Number(me.muc_luong * 2).toLocaleString('vi-VN'));
            $('#info_luong').show();
          }
        }
      }
    }
  }, 'json');
}

function loadUngLuong() {
  $.post('api.php', { action: 'list' }, function(res) {
    if (res.success) {
      var html = '';
      var colCount = isAdmin ? 7 : 6;
      $.each(res.data, function(i, u) {
        var badgeClass = 'badge-warning';
        if (u.trang_thai === 'Đã duyệt') badgeClass = 'badge-success';
        if (u.trang_thai === 'Từ chối') badgeClass = 'badge-danger';

        html += '<tr>' +
          '<td class="text-center">' + (i+1) + '</td>' +
          '<td><b>' + escHtml(u.ho_ten) + '</b><br><small class="text-muted">' + escHtml(u.ma_nv) + '</small></td>' +
          '<td class="text-right text-danger"><b>' + Number(u.so_tien_ung).toLocaleString('vi-VN') + '</b> <small>VNĐ</small></td>' +
          '<td class="text-center"><small>' + formatDate(u.ngay_ung) + '</small></td>' +
          '<td class="text-center"><span class="badge ' + badgeClass + '">' + escHtml(u.trang_thai) + '</span></td>' +
          '<td><small>' + escHtml(u.ghi_chu || '---') + '</small></td>';
        
        if (isAdmin) {
          html += '<td class="text-center">';
          if (u.trang_thai === 'Chờ duyệt') {
            html += '<button class="btn btn-success btn-sm mr-1" onclick="duyetPhieu(' + u.id + ')" title="Duyệt"><i class="fas fa-check"></i></button>' +
                    '<button class="btn btn-danger btn-sm" onclick="tuChoiPhieu(' + u.id + ')" title="Từ chối"><i class="fas fa-times"></i></button>';
          } else {
            html += '<small class="text-muted">Đã xử lý</small>';
          }
          html += '</td>';
        }
        html += '</tr>';
      });
      if ($.fn.DataTable.isDataTable('#tblUngLuong')) { $('#tblUngLuong').DataTable().destroy(); }
      $('#tbody-ungluong').html(html || '<tr><td colspan="' + colCount + '" class="text-center text-muted p-4">Chưa có phiếu ứng lương.</td></tr>');
      $('#tblUngLuong').DataTable({ "order": [] });
    }
  }, 'json');
}

function duyetPhieu(id) {
  Swal.fire({
    title: 'Duyệt phiếu ứng lương?',
    icon: 'question',
    showCancelButton: true, confirmButtonColor: '#28a745',
    cancelButtonText: 'Hủy', confirmButtonText: '<i class="fas fa-check"></i> Duyệt'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'approve', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadUngLuong(); }
        else { toastr.error(res.message); }
      }, 'json');
    }
  });
}

function tuChoiPhieu(id) {
  Swal.fire({
    title: 'Từ chối phiếu ứng lương?',
    icon: 'warning',
    showCancelButton: true, confirmButtonColor: '#d33',
    cancelButtonText: 'Hủy', confirmButtonText: '<i class="fas fa-times"></i> Từ chối'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'reject', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadUngLuong(); }
        else { toastr.error(res.message); }
      }, 'json');
    }
  });
}

function formatDate(dt) {
  if (!dt) return '';
  var d = new Date(dt);
  return ('0'+d.getDate()).slice(-2) + '/' + ('0'+(d.getMonth()+1)).slice(-2) + '/' + d.getFullYear() + ' ' + ('0'+d.getHours()).slice(-2) + ':' + ('0'+d.getMinutes()).slice(-2);
}

function escHtml(str) {
  if (!str) return '';
  var div = document.createElement('div');
  div.appendChild(document.createTextNode(str));
  return div.innerHTML;
}
</script>
