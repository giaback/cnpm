<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_login();

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        if (is_admin()) {
            
            $sql = "SELECT ul.*, nv.ho_ten, nv.ma_nv, tk_duyet.email as email_nguoi_duyet
                    FROM ung_luong ul 
                    JOIN nhan_vien nv ON ul.nhan_vien_id = nv.id 
                    LEFT JOIN tai_khoan tk_duyet ON ul.nguoi_duyet_id = tk_duyet.id
                    ORDER BY ul.ngay_ung DESC";
            json_response(true, 'OK', $pdo->query($sql)->fetchAll());
        } else {
            
            $nv_id = current_nhanvien_id();
            if (!$nv_id) {
                json_response(true, 'OK', []);
            }
            $sql = "SELECT ul.*, nv.ho_ten, nv.ma_nv
                    FROM ung_luong ul 
                    JOIN nhan_vien nv ON ul.nhan_vien_id = nv.id 
                    WHERE ul.nhan_vien_id = ?
                    ORDER BY ul.ngay_ung DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nv_id]);
            json_response(true, 'OK', $stmt->fetchAll());
        }
        break;

    case 'get_nhanvien':
        if (is_admin()) {
            
            $sql = "SELECT nv.id, nv.ho_ten, nv.ma_nv, cv.muc_luong 
                    FROM nhan_vien nv 
                    LEFT JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id
                    WHERE nv.trang_thai = 'Đang làm việc' 
                    ORDER BY nv.ho_ten";
            json_response(true, 'OK', $pdo->query($sql)->fetchAll());
        } else {
            
            $nv_id = current_nhanvien_id();
            if (!$nv_id) {
                json_response(true, 'OK', []);
            }
            $sql = "SELECT nv.id, nv.ho_ten, nv.ma_nv, cv.muc_luong 
                    FROM nhan_vien nv 
                    LEFT JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id
                    WHERE nv.id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nv_id]);
            json_response(true, 'OK', $stmt->fetchAll());
        }
        break;

    case 'create':
        $nv_id = intval($_POST['nhan_vien_id'] ?? 0);
        $so_tien = intval($_POST['so_tien_ung'] ?? 0);
        $ghi_chu = sanitize($_POST['ghi_chu'] ?? '');

        
        if (!is_admin()) {
            $my_nv_id = current_nhanvien_id();
            if ($nv_id != $my_nv_id) {
                json_response(false, 'Bạn chỉ được tạo phiếu ứng cho chính mình!');
            }
        }

        if ($nv_id <= 0 || $so_tien <= 0) {
            json_response(false, 'Vui lòng chọn nhân viên và nhập số tiền!');
        }

        
        $stmt = $pdo->prepare("SELECT cv.muc_luong FROM nhan_vien nv JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id WHERE nv.id = ?");
        $stmt->execute([$nv_id]);
        $muc_luong = $stmt->fetchColumn();

        if ($muc_luong && $so_tien > $muc_luong * 2) {
            json_response(false, 'Số tiền ứng vượt quá giới hạn 2 tháng lương (' . number_format($muc_luong * 2) . ' VNĐ)!');
        }

        try {
            $sql = "INSERT INTO ung_luong (nhan_vien_id, so_tien_ung, ghi_chu, trang_thai) VALUES (?, ?, ?, 'Chờ duyệt')";
            $pdo->prepare($sql)->execute([$nv_id, $so_tien, $ghi_chu]);
            json_response(true, 'Tạo phiếu ứng lương thành công! Đang chờ duyệt.');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi tạo phiếu ứng lương!');
        }
        break;

    case 'approve':
        check_admin(); 
        $id = intval($_POST['id'] ?? 0);
        $nguoi_duyet_id = current_user_id();
        try {
            $sql = "UPDATE ung_luong SET trang_thai = 'Đã duyệt', nguoi_duyet_id = ?, ngay_duyet = NOW() WHERE id = ?";
            $pdo->prepare($sql)->execute([$nguoi_duyet_id, $id]);
            json_response(true, 'Đã duyệt phiếu ứng lương!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi duyệt phiếu!');
        }
        break;

    case 'reject':
        check_admin(); 
        $id = intval($_POST['id'] ?? 0);
        $nguoi_duyet_id = current_user_id();
        try {
            $sql = "UPDATE ung_luong SET trang_thai = 'Từ chối', nguoi_duyet_id = ?, ngay_duyet = NOW() WHERE id = ?";
            $pdo->prepare($sql)->execute([$nguoi_duyet_id, $id]);
            json_response(true, 'Đã từ chối phiếu ứng lương!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi từ chối phiếu!');
        }
        break;

    default:
        json_response(false, 'Action không hợp lệ!');
}
