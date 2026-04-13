<?php
session_start();
include 'includes/ketnoi.php';

$thongbao = "";
$thanhcong = "";

// XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT ĐĂNG KÝ
if (isset($_POST['btnDangKy'])) {
    $hoten = $_POST['hoten'];
    $tendangnhap = $_POST['tendangnhap'];
    $email = $_POST['email'];
    $matkhau = $_POST['matkhau'];
    $xacnhanmatkhau = $_POST['xacnhanmatkhau'];

    if ($matkhau !== $xacnhanmatkhau) {
        $thongbao = "Mật khẩu xác nhận không khớp!";
    } else {
        $sql_check = "SELECT * FROM TaiKhoan WHERE TenDangNhap = '$tendangnhap' OR Email = '$email'";
        $kq_check = $conn->query($sql_check);

        if ($kq_check->num_rows > 0) {
            $thongbao = "Tên đăng nhập hoặc Email này đã được sử dụng!";
        } else {
            $sql_insert = "INSERT INTO TaiKhoan (TenDangNhap, MatKhau, HoTen, Email, MaQuyen) 
                           VALUES ('$tendangnhap', '$matkhau', '$hoten', '$email', 2)";
            
            if ($conn->query($sql_insert) === TRUE) {
                $thanhcong = "Đăng ký thành công! Đang chuyển đến trang đăng nhập...";
                echo "<script>
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 2000);
                      </script>";
            } else {
                $thongbao = "Đã xảy ra lỗi: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - SPhone Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css"> 
</head>
<body class="trang-dang-ky">

    <div class="khung-dang-ky">
        <div class="login-box">
            <div class="login-logo">
                <a href="index.php">
                    <img src="image/logo_xoanen.png" alt="SPhone Logo" style="width: 180px; margin-bottom: 20px;">
                </a>
            </div>

            <h2 style="color: #1e293b; margin-bottom: 25px; font-size: 26px; font-weight: 700;">ĐĂNG KÝ TÀI KHOẢN</h2>
            
            <?php 
                if($thongbao != "") { 
                    echo "<p class='alert error'><i class='fa-solid fa-circle-exclamation'></i> $thongbao</p>"; 
                } 
                if($thanhcong != "") { 
                    echo "<p class='alert success'><i class='fa-solid fa-circle-check'></i> $thanhcong</p>"; 
                } 
            ?>

            <form method="POST" action="register.php" class="login-form">
                <div class="nhom-nhap-lieu">
                    <label><i class="fa-solid fa-id-badge"></i> Họ và tên</label>
                    <input type="text" name="hoten" required placeholder="Nhập họ và tên của bạn" value="<?php echo isset($_POST['hoten']) ? $_POST['hoten'] : ''; ?>">
                </div>

                <div class="nhom-nhap-lieu">
                    <label><i class="fa-solid fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="Nhập địa chỉ email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                </div>

                <div class="nhom-nhap-lieu">
                    <label><i class="fa-solid fa-user"></i> Tên đăng nhập</label>
                    <input type="text" name="tendangnhap" required placeholder="Viết liền, không dấu" value="<?php echo isset($_POST['tendangnhap']) ? $_POST['tendangnhap'] : ''; ?>">
                </div>

                <div class="nhom-nhap-lieu">
                    <label><i class="fa-solid fa-lock"></i> Mật khẩu</label>
                    <input type="password" name="matkhau" required placeholder="Ít nhất 6 ký tự" minlength="6">
                </div>

                <div class="nhom-nhap-lieu">
                    <label><i class="fa-solid fa-lock"></i> Xác nhận mật khẩu</label>
                    <input type="password" name="xacnhanmatkhau" required placeholder="Nhập lại mật khẩu ở trên">
                </div>

                <button type="submit" name="btnDangKy" class="nut-dang-nhap">ĐĂNG KÝ NGAY</button>
            </form>

            <div class="login-footer" style="margin-top: 25px; font-size: 14px; color: #64748b;">
                <span>Đã có tài khoản? <a href="login.php" style="color: #2f80ed; font-weight: 600; text-decoration: none;">Đăng nhập ngay</a></span>
            </div>
        </div>
    </div>
<style>
       


</body>
</html>