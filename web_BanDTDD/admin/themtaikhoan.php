<?php
session_start();
include '../includes/ketnoi.php';

if (isset($_POST['btnThem'])) {
    $tdn = $_POST['TenDangNhap'];
    $mk = $_POST['MatKhau']; 
    $ht = $_POST['HoTen'];
    $quyen = $_POST['MaQuyen'];
    $email = $_POST['Email'];
    $sdt = $_POST['SoDienThoai'];
    
    // KIỂM TRA TÊN ĐĂNG NHẬP ĐÃ TỒN TẠI CHƯA
    $sql_kiemtra = "SELECT * FROM TaiKhoan WHERE TenDangNhap = '$tdn'";
    $kq_kiemtra = $conn->query($sql_kiemtra);

    if ($kq_kiemtra->num_rows > 0) {
        // Nếu tìm thấy > 0 kết quả báo lỗi trùng tên đăng nhập
        echo "<script>alert('Lỗi: Tên đăng nhập này đã tồn tại! Vui lòng chọn tên khác.');</script>";
    } else {
        // Thêm vào CSDL
        $sql_them = "INSERT INTO TaiKhoan (TenDangNhap, MatKhau, HoTen, Email, SoDienThoai, MaQuyen) 
                     VALUES ('$tdn', '$mk', '$ht', '$email', '$sdt', $quyen)";
                     
        if ($conn->query($sql_them)) {
            echo "<script>alert('Thêm tài khoản thành công!'); window.location.href='quanlytaikhoan.php';</script>";
        } else {
            echo "Lỗi: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Thêm Tài Khoản</title>

    <style>

        body { font-family: Arial; background: #f4f6f9; }

        .form-khung { max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }

        .form-group { margin-bottom: 15px; }

        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }

        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }

        .btn-luu { background: #2f80ed; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px;}

    </style>

</head>

<body>

    <div class="form-khung">

        <h2 style="text-align: center; color: #333;">Thêm Tài Khoản Mới</h2>

        <form action="themtaikhoan.php" method="POST">

            <div class="form-group">

                <label>Tên đăng nhập:</label>

                <input type="text" name="TenDangNhap" required>

            </div>

            <div class="form-group">

                <label>Mật khẩu:</label>

                <input type="password" name="MatKhau" required>

            </div>

            <div class="form-group">

                <label>Họ Tên:</label>

                <input type="text" name="HoTen" required>

            </div>

            <div class="form-group">

                <label>Email:</label>

                <input type="email" name="Email" required>

            </div>

            <div class="form-group">

                <label>Số Điện Thoại:</label>

                <input type="text" name="SoDienThoai" required>

            </div>

            <div class="form-group">

                <label>Quyền:</label>

                <select name="MaQuyen">

                    <option value="2">Khách hàng (2)</option>

                    <option value="1">Quản trị viên (1)</option>

                </select>

            </div>

           

            <button type="submit" name="btnThem" class="btn-luu">Lưu Tài Khoản</button>

            <div style="text-align: center; margin-top: 15px;">

                <a href="quanlytaikhoan.php" style="color: #666; text-decoration: none;">&laquo; Quay lại</a>

            </div>

        </form>

    </div>

</body>

</html>