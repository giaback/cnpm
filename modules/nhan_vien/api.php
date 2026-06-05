<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        $trang_thai = $_POST['trang_thai'] ?? 'Đang làm việc';
        $sql = "SELECT nv.*, pb.ten_phong, cv.ten_chuc_vu 
                FROM nhan_vien nv
                LEFT JOIN phong_ban pb ON nv.phong_ban_id = pb.id
                LEFT JOIN chuc_vu cv ON nv.chuc_vu_id = cv.id
                WHERE nv.trang_thai = ?
                ORDER BY nv.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$trang_thai]);
        json_response(true, 'OK', $stmt->fetchAll());
        break;

    case 'add':
        $ma_nv = sanitize($_POST['ma_nv'] ?? '');
        $ho_ten = sanitize($_POST['ho_ten'] ?? '');
        $gioi_tinh = $_POST['gioi_tinh'] ?? 'Nam';
        $ngay_sinh = $_POST['ngay_sinh'] ?? null;
        $dia_chi = sanitize($_POST['dia_chi'] ?? '');
        $so_dien_thoai = sanitize($_POST['so_dien_thoai'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phong_ban_id = intval($_POST['phong_ban_id'] ?? 0);
        $chuc_vu_id = intval($_POST['chuc_vu_id'] ?? 0);
        $ngay_vao_lam = $_POST['ngay_vao_lam'] ?? null;

        if (empty($ma_nv) || empty($ho_ten)) {
            json_response(false, 'Mã NV và Họ tên là bắt buộc!');
        }

        $ten_anh = 'avatar5.png';
        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] == 0) {
            $validate = validate_upload($_FILES['anh_dai_dien']);
            if (!$validate['valid']) { json_response(false, $validate['message']); }
            $ten_anh = time() . '_' . basename($_FILES['anh_dai_dien']['name']);
            move_uploaded_file($_FILES['anh_dai_dien']['tmp_name'], '../../dist/img/' . $ten_anh);
        }

        try {
            $sql = "INSERT INTO nhan_vien (ma_nv, ho_ten, gioi_tinh, ngay_sinh, dia_chi, so_dien_thoai, email, phong_ban_id, chuc_vu_id, anh_dai_dien, ngay_vao_lam) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$ma_nv, $ho_ten, $gioi_tinh, $ngay_sinh ?: null, $dia_chi, $so_dien_thoai, $email, $phong_ban_id ?: null, $chuc_vu_id ?: null, $ten_anh, $ngay_vao_lam ?: null]);
            json_response(true, 'Thêm nhân viên thành công!');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { json_response(false, 'Mã nhân viên đã tồn tại!'); }
            json_response(false, 'Lỗi thêm nhân viên!');
        }
        break;

    case 'edit':
        $id = intval($_POST['id'] ?? 0);
        $ho_ten = sanitize($_POST['ho_ten'] ?? '');
        $gioi_tinh = $_POST['gioi_tinh'] ?? 'Nam';
        $ngay_sinh = $_POST['ngay_sinh'] ?? null;
        $dia_chi = sanitize($_POST['dia_chi'] ?? '');
        $so_dien_thoai = sanitize($_POST['so_dien_thoai'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phong_ban_id = intval($_POST['phong_ban_id'] ?? 0);
        $chuc_vu_id = intval($_POST['chuc_vu_id'] ?? 0);
        $trang_thai = $_POST['trang_thai'] ?? 'Đang làm việc';
        $ngay_vao_lam = $_POST['ngay_vao_lam'] ?? null;
        $ten_anh = $_POST['anh_cu'] ?? 'avatar5.png';

        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] == 0) {
            $validate = validate_upload($_FILES['anh_dai_dien']);
            if (!$validate['valid']) { json_response(false, $validate['message']); }
            $ten_anh = time() . '_' . basename($_FILES['anh_dai_dien']['name']);
            move_uploaded_file($_FILES['anh_dai_dien']['tmp_name'], '../../dist/img/' . $ten_anh);
        }

        try {
            $sql = "UPDATE nhan_vien SET ho_ten=?, gioi_tinh=?, ngay_sinh=?, dia_chi=?, so_dien_thoai=?, email=?, phong_ban_id=?, chuc_vu_id=?, trang_thai=?, anh_dai_dien=?, ngay_vao_lam=? WHERE id=?";
            $pdo->prepare($sql)->execute([$ho_ten, $gioi_tinh, $ngay_sinh ?: null, $dia_chi, $so_dien_thoai, $email, $phong_ban_id ?: null, $chuc_vu_id ?: null, $trang_thai, $ten_anh, $ngay_vao_lam ?: null, $id]);
            json_response(true, 'Cập nhật nhân viên thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi cập nhật nhân viên!');
        }
        break;

    case 'delete':
        
        $id = intval($_POST['id'] ?? 0);
        try {
            $pdo->prepare("UPDATE nhan_vien SET trang_thai = 'Đã nghỉ việc' WHERE id = ?")->execute([$id]);
            json_response(true, 'Đã chuyển nhân viên sang trạng thái Nghỉ việc!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi cập nhật trạng thái!');
        }
        break;

    default:
        json_response(false, 'Action không hợp lệ!');
}
?>
