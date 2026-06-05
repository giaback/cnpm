<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        echo "<script>alert('Vui lòng nhập email và mật khẩu!'); window.location.href='login.php';</script>";
        exit();
    }

    $sql = "SELECT tk.*, nv.ho_ten, nv.anh_dai_dien 
            FROM tai_khoan tk 
            LEFT JOIN nhan_vien nv ON tk.nhan_vien_id = nv.id 
            WHERE tk.email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mat_khau'])) {
        
        session_regenerate_id(true);

        
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['user_email']   = $user['email'];
        $_SESSION['quyen']        = $user['quyen'];
        $_SESSION['nhan_vien_id'] = $user['nhan_vien_id'];
        $_SESSION['ho_ten']       = $user['ho_ten'] ?? '';
        $_SESSION['anh_dai_dien'] = $user['anh_dai_dien'] ?? 'avatar5.png';
        $_SESSION['login_time']   = time();
        $_SESSION['ip_address']   = $_SERVER['REMOTE_ADDR'];

        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Tài khoản hoặc mật khẩu không chính xác!'); window.location.href='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}