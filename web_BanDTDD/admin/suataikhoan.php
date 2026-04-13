<?php
session_start();
include '../includes/ketnoi.php';

// Lấy thông tin tài khoản cũ đổ ra Form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_lay = "SELECT * FROM TaiKhoan WHERE MaTaiKhoan = $id";
    $kq_lay = $conn->query($sql_lay);
    $row = $kq_lay->fetch_assoc();
}

// Xử lý Cập nhật
if (isset($_POST['btnSua'])) {
    $ht = $_POST['HoTen'];
    $email = $_POST['Email'];
    $sdt = $_POST['SoDienThoai'];
    $quyen = $_POST['MaQuyen'];
    
    
    // Nếu có nhập mật khẩu mới thì đổi, không nhập thì giữ nguyên mk cũ
    if ($_POST['MatKhauMoi'] != '') {
        $mk = $_POST['MatKhauMoi']; 
        $sql_sua = "UPDATE TaiKhoan SET HoTen='$ht', MatKhau='$mk', Email='$email', SoDienThoai='$sdt', MaQuyen=$quyen WHERE MaTaiKhoan=$id";
    } else {
        $sql_sua = "UPDATE TaiKhoan SET HoTen='$ht', Email='$email', SoDienThoai='$sdt', MaQuyen=$quyen WHERE MaTaiKhoan=$id";
    }

    if ($conn->query($sql_sua)) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='quanlytaikhoan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Tài Khoản</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .form-khung { max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-luu { background: #ffc107; color: #000; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold;}
    </style>
</head>
<body>
    <div class="form-khung">
        <h2 style="text-align: center; color: #333;">Sửa Thông Tin Tài Khoản</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Tên đăng nhập (Không được sửa):</label>
                <input type="text" value="<?php echo $row['TenDangNhap']; ?>" readonly style="background: #e9ecef;">
            </div>
            <div class="form-group">
                <label>Họ Tên:</label>
                <input type="text" name="HoTen" value="<?php echo $row['HoTen']; ?>" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu mới (Để trống nếu không muốn đổi):</label>
                <input type="password" name="MatKhauMoi" placeholder="Nhập mật khẩu mới...">
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="Email" value="<?php echo $row['Email']; ?>" required>
            </div>
            <div class="form-group">
                <label>Số Điện Thoại:</label>
                <input type="text" name="SoDienThoai" value="<?php echo $row['SoDienThoai']; ?>" required>
            </div>
            <div class="form-group">
                <label>Quyền:</label>
                <select name="MaQuyen">
                    <option value="2" <?php if($row['MaQuyen'] == 2) echo "selected"; ?>>Khách hàng (2)</option>
                    <option value="1" <?php if($row['MaQuyen'] == 1) echo "selected"; ?>>Quản trị viên (1)</option>
                </select>
            </div>
            
            <button type="submit" name="btnSua" class="btn-luu">Cập Nhật</button>
            <div style="text-align: center; margin-top: 15px;">
                <a href="quanlytaikhoan.php" style="color: #666; text-decoration: none;">&laquo; Hủy và Quay lại</a>
            </div>
        </form>
    </div>
</body>
</html>