<?php
$host = '127.0.0.1';
$db   = 'do_an_nhan_su';
$user = 'root'; 
$pass = '';     
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Nếu lỗi 1049 (Unknown database - Không tìm thấy CSDL)
    if ($e->getCode() == 1049) {
        try {
            // Bước 1: Kết nối MySQL mà không chọn database cụ thể
            $dsn_no_db = "mysql:host=$host;charset=$charset";
            $pdo = new PDO($dsn_no_db, $user, $pass, $options);
            
            // Bước 2: Tự động tạo database trước
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$db`");
            
            // Bước 3: Tìm file SQL mới nhất để import
            $sql_file = __DIR__ . '/../do_an_nhan_su.sql';
            if (!file_exists($sql_file)) {
                $sql_file = __DIR__ . '/../database.sql'; // Fallback
            }
            
            if (file_exists($sql_file)) {
                $sql_content = file_get_contents($sql_file);
                
                // Bước 4: Chạy file SQL để tạo bảng và dữ liệu
                $pdo->exec($sql_content);
                
                // Bước 5: Kết nối lại với database vừa được tạo
                $pdo = new PDO($dsn, $user, $pass, $options);
            } else {
                die("Lỗi: Không tìm thấy file SQL nào để tự động cài đặt hệ thống!");
            }
        } catch (\PDOException $ex) {
            die("Lỗi tự động tạo Database: " . $ex->getMessage());
        }
    } else {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}
