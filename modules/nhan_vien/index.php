<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'active';
if ($status_filter == 'nghi') {
    $title = "Nhân Viên Đã Nghỉ Việc";
    $statusVal = 'Đã nghỉ việc';
} else {
    $title = "Nhân Viên Đang Làm Việc";
    $statusVal = 'Đang làm việc';
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1><i class="fas fa-users text-primary"></i> <?= $title ?></h1></div>
        <div class="col-sm-6 text-right">
          <a href="create.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Thêm Nhân Viên</a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card shadow">
        <div class="card-body">
          <table id="tblNhanVien" class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-light text-center">
                <th width="50">STT</th>
                <th>Mã NV</th>
                <th width="60">Ảnh</th>
                <th>Họ và Tên</th>
                <th>Phòng Ban</th>
                <th>Chức Vụ</th>
                <th>SĐT</th>
                <th>Trạng Thái</th>
                <th width="120">Thao tác</th>
              </tr>
            </thead>
            <tbody id="tbody-nhanvien"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../includes/footer.php'; ?>
<script>
var statusFilter = '<?= $statusVal ?>';

$(function() { loadNhanVien(); });

function loadNhanVien() {
  $.ajax({
    url: 'api.php', type: 'POST',
    data: { action: 'list', trang_thai: statusFilter },
    dataType: 'json',
    success: function(res) {
      if (res.success) {
        var html = '';
        $.each(res.data, function(i, nv) {
          var anhSrc = nv.anh_dai_dien ? '../../dist/img/' + nv.anh_dai_dien : '../../dist/img/avatar5.png';
          var badgeClass = nv.trang_thai === 'Đang làm việc' ? 'badge-success' : 'badge-danger';
          html += '<tr>' +
            '<td class="text-center">' + (i+1) + '</td>' +
            '<td class="text-center"><b>' + escHtml(nv.ma_nv) + '</b></td>' +
            '<td class="text-center"><img src="' + anhSrc + '" onerror="this.src=\'../../dist/img/avatar5.png\'" class="img-circle elevation-1" style="width:40px;height:40px;object-fit:cover;" alt=""></td>' +
            '<td>' + escHtml(nv.ho_ten) + '</td>' +
            '<td>' + escHtml(nv.ten_phong || '---') + '</td>' +
            '<td><span class="badge badge-info">' + escHtml(nv.ten_chuc_vu || '---') + '</span></td>' +
            '<td>' + escHtml(nv.so_dien_thoai || '---') + '</td>' +
            '<td class="text-center"><span class="badge ' + badgeClass + '">' + escHtml(nv.trang_thai) + '</span></td>' +
            '<td class="text-center">' +
              '<a href="edit.php?id=' + nv.id + '" class="btn btn-info btn-sm mr-1" title="Sửa"><i class="fas fa-edit"></i></a>';
          if (nv.trang_thai === 'Đang làm việc') {
            html += '<button class="btn btn-danger btn-sm" onclick="choNghiViec(' + nv.id + ',\'' + escHtml(nv.ho_ten) + '\')" title="Cho nghỉ việc"><i class="fas fa-user-slash"></i></button>';
          }
          html += '</td></tr>';
        });
        if ($.fn.DataTable.isDataTable('#tblNhanVien')) { $('#tblNhanVien').DataTable().destroy(); }
        $('#tbody-nhanvien').html(html || '<tr><td colspan="9" class="text-center text-muted p-4">Không có dữ liệu.</td></tr>');
        $('#tblNhanVien').DataTable({ "order": [] });
      }
    }
  });
}

function choNghiViec(id, ten) {
  Swal.fire({
    title: 'Xác nhận cho nghỉ việc?',
    html: 'Nhân viên <b>' + ten + '</b> sẽ chuyển sang trạng thái <span class="text-danger">Đã nghỉ việc</span>.',
    icon: 'warning',
    showCancelButton: true, confirmButtonColor: '#d33',
    cancelButtonText: 'Hủy', confirmButtonText: 'Xác nhận'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('api.php', { action: 'delete', id: id }, function(res) {
        if (res.success) { toastr.success(res.message); loadNhanVien(); }
        else { toastr.error(res.message); }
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
