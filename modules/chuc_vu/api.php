<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        $stmt = $pdo->query("SELECT * FROM chuc_vu ORDER BY id ASC");
        $data = $stmt->fetchAll();
        json_response(true, 'OK', $data);
        break;

    case 'get':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM chuc_vu WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) { json_response(true, 'OK', $row); }
        else { json_response(false, 'Không tìm thấy chức vụ!'); }
        break;

    case 'add':
        $ma_chuc_vu = sanitize($_POST['ma_chuc_vu'] ?? '');
        $ten_chuc_vu = sanitize($_POST['ten_chuc_vu'] ?? '');
        $muc_luong = intval($_POST['muc_luong'] ?? 0);

        if (empty($ma_chuc_vu) || empty($ten_chuc_vu)) {
            json_response(false, 'Vui lòng nhập đầy đủ Mã và Tên chức vụ!');
        }

        try {
            $sql = "INSERT INTO chuc_vu (ma_chuc_vu, ten_chuc_vu, muc_luong) VALUES (?, ?, ?)";
            $pdo->prepare($sql)->execute([$ma_chuc_vu, $ten_chuc_vu, $muc_luong]);
            json_response(true, 'Thêm chức vụ thành công!');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { json_response(false, 'Mã chức vụ đã tồn tại!'); }
            json_response(false, 'Lỗi thêm chức vụ!');
        }
        break;

    case 'edit':
        $id = intval($_POST['id'] ?? 0);
        $ten_chuc_vu = sanitize($_POST['ten_chuc_vu'] ?? '');
        $muc_luong = intval($_POST['muc_luong'] ?? 0);

        if (empty($ten_chuc_vu)) {
            json_response(false, 'Vui lòng nhập tên chức vụ!');
        }

        try {
            $sql = "UPDATE chuc_vu SET ten_chuc_vu = ?, muc_luong = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$ten_chuc_vu, $muc_luong, $id]);
            json_response(true, 'Cập nhật chức vụ thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi cập nhật chức vụ!');
        }
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM nhan_vien WHERE chuc_vu_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            json_response(false, "Không thể xóa! Có $count nhân viên đang giữ chức vụ này.");
        }

        try {
            $pdo->prepare("DELETE FROM chuc_vu WHERE id = ?")->execute([$id]);
            json_response(true, 'Xóa chức vụ thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi xóa chức vụ!');
        }
        break;

    case 'get_bangluong':
        $sql = "SELECT nv.ma_nv, nv.ho_ten, cv.ten_chuc_vu, cv.muc_luong 
                FROM nhan_vien nv 
                JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id 
                WHERE nv.trang_thai = 'Đang làm việc'
                ORDER BY cv.id ASC, nv.ma_nv ASC";
        $data = $pdo->query($sql)->fetchAll();
        json_response(true, 'OK', $data);
        break;

    default:
        json_response(false, 'Action không hợp lệ!');
}
?>
