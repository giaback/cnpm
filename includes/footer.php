<footer class="main-footer text-center" style="font-size:0.85rem;">
    <strong>&copy; <?= date('Y') ?> Đồ án thực tập</strong> | Hệ thống Quản lý nhân sự
  </footer>
</div>
<!-- jQuery -->
<script src="/quanly_nhansu/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="/quanly_nhansu/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="/quanly_nhansu/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="/quanly_nhansu/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="/quanly_nhansu/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="/quanly_nhansu/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="/quanly_nhansu/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Select2 -->
<script src="/quanly_nhansu/plugins/select2/js/select2.full.min.js"></script>
<!-- Toastr -->
<script src="/quanly_nhansu/plugins/toastr/toastr.min.js"></script>
<!-- AdminLTE -->
<script src="/quanly_nhansu/dist/js/adminlte.min.js"></script>

<script>
  
  toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
  };
  
  
  $.extend(true, $.fn.dataTable.defaults, {
    "language": {
      "lengthMenu": "Hiển thị _MENU_ dòng",
      "zeroRecords": "Không tìm thấy dữ liệu phù hợp",
      "info": "Hiển thị _START_ đến _END_ của _TOTAL_ bản ghi",
      "infoEmpty": "Không có dữ liệu",
      "infoFiltered": "(lọc từ _MAX_ bản ghi)",
      "search": "Tìm kiếm:",
      "paginate": {
        "first": "Đầu",
        "last": "Cuối",
        "next": "Sau",
        "previous": "Trước"
      }
    },
    "responsive": true,
    "autoWidth": false
  });
</script>
</body>
</html>