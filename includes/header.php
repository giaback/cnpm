<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Hệ thống Quản lý nhân sự - Đồ án thực tập">
  <title>Hệ thống Quản lý nhân sự</title>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="/quanly_nhansu/plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="/quanly_nhansu/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="/quanly_nhansu/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="/quanly_nhansu/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="/quanly_nhansu/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="/quanly_nhansu/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="/quanly_nhansu/plugins/toastr/toastr.min.css">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="/quanly_nhansu/dist/css/adminlte.min.css">

  <style>
    body, .content-wrapper, .main-sidebar, .card, .table, .form-control, .btn, .modal {
      font-family: 'Inter', sans-serif !important;
    }
    .content-wrapper {
      background: #f0f2f5;
    }
    .small-box {
      border-radius: 10px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .small-box:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .card {
      border-radius: 10px;
      border: none;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .card-header {
      border-radius: 10px 10px 0 0 !important;
    }
    .table thead th {
      border-top: none;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }
    .btn {
      border-radius: 6px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .badge {
      font-weight: 500;
      padding: 5px 10px;
      border-radius: 20px;
    }
    .nav-sidebar .nav-link.active {
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,123,255,0.3);
    }
    .main-sidebar {
      background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%) !important;
    }
    .brand-link {
      border-bottom: 1px solid rgba(255,255,255,0.1) !important;
    }
    .modal-header {
      border-radius: 10px 10px 0 0;
    }
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 20px;
      padding: 5px 15px;
    }
    .loading-overlay {
      position: absolute; top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(255,255,255,0.8);
      display: flex; align-items: center; justify-content: center;
      z-index: 10;
    }
    .profile-user-img {
      border: 3px solid rgba(255,255,255,0.2);
    }
    
    .card { animation: fadeInUp 0.4s ease; }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light" style="box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/quanly_nhansu/index.php" class="nav-link"><i class="fas fa-home"></i> Trang chủ</a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link text-secondary" href="/quanly_nhansu/modules/ca_nhan/index.php">
          <i class="fas fa-user-cog"></i> Tài khoản
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-danger" href="/quanly_nhansu/logout.php">
          <i class="fas fa-sign-out-alt"></i> Đăng xuất
        </a>
      </li>
    </ul>
  </nav>