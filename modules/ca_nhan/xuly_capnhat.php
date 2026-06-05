<?php
session_start();
if (!isset($_SESSION['user_id'])) { exit(); }
require_once '../../config/database.php';
require_once '../../config/helpers.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $email = trim($_POST['email'] ?? '');
    $new_pass = $_POST['new_pass'] ?? '';
    $confirm_pass = $_POST['confirm_pass'] ?? '';

    if (empty($email)) {
        json_response(false, 'Email không được để trống!');
    }

    try {
        
        $sql = "UPDATE tai_khoan SET email = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $user_id]);
        $_SESSION['user_email'] = $email; 

        
        if (!empty($new_pass)) {
            if ($new_pass !== $confirm_pass) {
                json_response(false, 'Mật khẩu xác nhận không khớp!');
            }
            if (strlen($new_pass) < 6) {
                json_response(false, 'Mật khẩu phải có ít nhất 6 ký tự!');
            }
            
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $sql_pass = "UPDATE tai_khoan SET mat_khau = ? WHERE id = ?";
            $pdo->prepare($sql_pass)->execute([$hashed_pass, $user_id]);
        }

        json_response(true, 'Cập nhật tài khoản thành công!');
    } catch (Exception $e) {
        json_response(false, 'Lỗi: Email có thể đã tồn tại!');
    }
}