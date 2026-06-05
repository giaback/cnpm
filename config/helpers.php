<?php
/**
 * Hàm tiện ích dùng chung cho toàn hệ thống
 */

// Khởi tạo session an toàn
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Kiểm tra đăng nhập
function check_login() {
    init_session();
    if (!isset($_SESSION['user_id'])) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn! Vui lòng đăng nhập lại.', 'redirect' => '/quanly_nhansu/login.php']);
            exit();
        }
        header("Location: /quanly_nhansu/login.php");
        exit();
    }
}

// Kiểm tra quyền admin — chặn nếu không phải admin
function check_admin() {
    check_login();
    if (!is_admin()) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện thao tác này!']);
            exit();
        }
        // Redirect về dashboard với thông báo
        header("Location: /quanly_nhansu/index.php?err=forbidden");
        exit();
    }
}

// Kiểm tra user hiện tại có phải admin không
function is_admin() {
    init_session();
    return isset($_SESSION['quyen']) && $_SESSION['quyen'] === 'admin';
}

// Lấy ID user hiện tại
function current_user_id() {
    init_session();
    return $_SESSION['user_id'] ?? 0;
}

// Lấy quyền user hiện tại
function current_user_role() {
    init_session();
    return $_SESSION['quyen'] ?? 'nhan_vien';
}

// Lấy nhan_vien_id của user đang đăng nhập
function current_nhanvien_id() {
    init_session();
    return $_SESSION['nhan_vien_id'] ?? null;
}

// Trả response JSON chuẩn
function json_response($success, $message, $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

// Lọc dữ liệu đầu vào
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validate upload file ảnh
function validate_upload($file, $max_size = 2097152) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'message' => 'Lỗi upload file!'];
    }
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'message' => 'File ảnh không được vượt quá ' . ($max_size / 1048576) . 'MB!'];
    }
    if (!in_array($file['type'], $allowed_types)) {
        return ['valid' => false, 'message' => 'Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP!'];
    }
    return ['valid' => true, 'message' => 'OK'];
}
