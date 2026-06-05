<?php

session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';
check_admin();

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        $sql = "SELECT tk.id, tk.email, tk.quyen, tk.nhan_vien_id, tk.ngay_tao, nv.ho_ten, nv.ma_nv 
                FROM tai_khoan tk 
                LEFT JOIN nhan_vien nv ON tk.nhan_vien_id = nv.id 
                ORDER BY tk.id DESC";
        json_response(true, 'OK', $pdo->query($sql)->fetchAll());
        break;

    case 'get':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT id, email, quyen, nhan_vien_id FROM tai_khoan WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) { json_response(true, 'OK', $row); }
        else { json_response(false, 'Không tìm thấy tài khoản!'); }
        break;

    case 'get_available_nv':
        
        $exclude_id = intval($_POST['exclude_tk_id'] ?? 0);
        $sql = "SELECT nv.id, nv.ma_nv, nv.ho_ten 
                FROM nhan_vien nv 
                WHERE nv.trang_thai = 'Đang làm việc' 
                AND nv.id NOT IN (
                    SELECT nhan_vien_id FROM tai_khoan WHERE nhan_vien_id IS NOT NULL" .
                    ($exclude_id > 0 ? " AND id != $exclude_id" : "") .
                ")
                ORDER BY nv.ho_ten";
        json_response(true, 'OK', $pdo->query($sql)->fetchAll());
        break;

    case 'add':
        $email = sanitize($_POST['email'] ?? '');
        $mat_khau = $_POST['mat_khau'] ?? '';
        $quyen = $_POST['quyen'] ?? 'nhan_vien';
        $nhan_vien_id = intval($_POST['nhan_vien_id'] ?? 0);

        if (empty($email) || empty($mat_khau)) {
            json_response(false, 'Email và mật khẩu là bắt buộc!');
        }
        if (strlen($mat_khau) < 6) {
            json_response(false, 'Mật khẩu phải có ít nhất 6 ký tự!');
        }

        try {
            $hashed = password_hash($mat_khau, PASSWORD_DEFAULT);
            $sql = "INSERT INTO tai_khoan (email, mat_khau, quyen, nhan_vien_id) VALUES (?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$email, $hashed, $quyen, $nhan_vien_id ?: null]);
            json_response(true, 'Tạo tài khoản thành công!');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                json_response(false, 'Email hoặc nhân viên đã được liên kết!');
            }
            json_response(false, 'Lỗi tạo tài khoản!');
        }
        break;

    case 'edit':
        $id = intval($_POST['id'] ?? 0);
        $email = sanitize($_POST['email'] ?? '');
        $quyen = $_POST['quyen'] ?? 'nhan_vien';
        $nhan_vien_id = intval($_POST['nhan_vien_id'] ?? 0);
        $mat_khau_moi = $_POST['mat_khau_moi'] ?? '';

        if (empty($email)) {
            json_response(false, 'Email là bắt buộc!');
        }

        try {
            $sql = "UPDATE tai_khoan SET email = ?, quyen = ?, nhan_vien_id = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$email, $quyen, $nhan_vien_id ?: null, $id]);

            if (!empty($mat_khau_moi)) {
                if (strlen($mat_khau_moi) < 6) {
                    json_response(false, 'Mật khẩu mới phải có ít nhất 6 ký tự!');
                }
                $hashed = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE tai_khoan SET mat_khau = ? WHERE id = ?")->execute([$hashed, $id]);
            }

            json_response(true, 'Cập nhật tài khoản thành công!');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                json_response(false, 'Email hoặc nhân viên đã được liên kết!');
            }
            json_response(false, 'Lỗi cập nhật!');
        }
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        
        if ($id == $_SESSION['user_id']) {
            json_response(false, 'Không thể xóa tài khoản đang đăng nhập!');
        }
        try {
            $pdo->prepare("DELETE FROM tai_khoan WHERE id = ?")->execute([$id]);
            json_response(true, 'Xóa tài khoản thành công!');
        } catch (PDOException $e) {
            json_response(false, 'Lỗi xóa tài khoản!');
        }
        break;

    default:
        json_response(false, 'Action không hợp lệ!');
}
?>
