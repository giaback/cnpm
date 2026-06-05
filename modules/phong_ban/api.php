<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        $stmt = $pdo->query("SELECT * FROM phong_ban ORDER BY id DESC");
        $data = $stmt->fetchAll();
        json_response(true, 'OK', $data);
        break;

    case 'get':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM phong_ban WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            json_response(true, 'OK', $row);
        } else {
            json_response(false, 'Không tìm thấy phòng ban!');
        }
        break;

    case 'add':
        $ma_phong = sanitize($_POST['ma_phong'] ?? '');
        $ten_phong = sanitize($_POST['ten_phong'] ?? '');
        $mo_ta = sanitize($_POST['mo_ta'] ?? '');

        if (empty($ma_phong) || empty($ten_phong)) {
            json_response(false, 'Vui lòng nhập đầy đủ Mã phòng và Tên phòng!');
        }

        try {
            $sql = "INSERT INTO phong_ban (ma_phong, ten_phong, mo_ta) VALUES (?, ?, ?)";
            $pdo->prepare($sql)->execute([$ma_phong, $ten_phong, $mo_ta]);
            json_response(true, 'Thêm phòng ban thành công!');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                json_response(false, 'Mã phòng đã tồn tại!');
            }
            json_response(false, 'Lỗi thêm phòng ban!');
        }
        break;

    case 'edit':
        $id = intval($_POST['id'] ?? 0);
        $ten_phong = sanitize($_POST['ten_phong'] ?? '');
        $mo_ta = sanitize($_POST['mo_ta'] ?? '');

        if (empty($ten_phong)) {
            json_response(false, 'Vui lòng nhập tên phòng ban!');
        }

        try {
            $sql = "UPDATE phong_ban SET ten_phong = ?, mo_ta = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$ten_phong, $mo_ta, $id]);
            json_response(true, 'Cập nhật phòng ban thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi cập nhật phòng ban!');
        }
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM nhan_vien WHERE phong_ban_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            json_response(false, "Không thể xóa! Phòng ban còn $count nhân viên.");
        }

        try {
            $pdo->prepare("DELETE FROM phong_ban WHERE id = ?")->execute([$id]);
            json_response(true, 'Xóa phòng ban thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi xóa phòng ban!');
        }
        break;

    default:
        json_response(false, 'Action không hợp lệ!');
}
?>
