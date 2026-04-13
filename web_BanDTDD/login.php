<?php
session_start();
include 'includes/ketnoi.php';

// ==========================================
//  ĐĂNG NHẬP BẰNG GOOGLE API
// ==========================================
if (isset($_POST['credential'])) {
    $token = $_POST['credential'];
    
    // Gửi token lên Google để giải mã lấy Email và Tên
    $api_url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $token;
    $response = file_get_contents($api_url);
    $user_data = json_decode($response, true);

    if (isset($user_data['email'])) {
        $email = $user_data['email'];
        $hoTen = $user_data['name'];
        
        // Kiểm tra xem Email đã có trong Database chưa
        $sql_check = "SELECT * FROM TaiKhoan WHERE TenDangNhap = '$email'";
        $kq = $conn->query($sql_check);

        if ($kq->num_rows > 0) {
            // KHÁCH CŨ
            $row = $kq->fetch_assoc();
            $_SESSION['HoTen'] = $row['HoTen'];
            $_SESSION['MaQuyen'] = $row['MaQuyen'];
            $_SESSION['TenDangNhap'] = $row['TenDangNhap'];
        } else {
            // KHÁCH MỚI -> Tự tạo tài khoản
            $matKhauAo = md5(rand(1000, 9999) . 'Google'); 
            $sql_insert = "INSERT INTO TaiKhoan (TenDangNhap, MatKhau, HoTen, Email, MaQuyen) VALUES ('$email', '$matKhauAo', '$hoTen', '$email', 2)";
            $conn->query($sql_insert);

            $_SESSION['HoTen'] = $hoTen;
            $_SESSION['MaQuyen'] = 2; 
            $_SESSION['TenDangNhap'] = $email;
        }

        echo "<script>
                alert('Đăng nhập Google thành công! Xin chào $hoTen');
                window.location.href = 'index.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Lỗi xác thực Google!');</script>";
    }
}

// ==========================================
//XỬ LÝ ĐĂNG NHẬP BẰNG TAY (MANUAL)
// ==========================================
$thongbao = "";
if (isset($_POST['btnDangNhap'])) {
    $user = $_POST['tendangnhap'];
    $pass = $_POST['matkhau'];

    $sql = "SELECT * FROM TaiKhoan WHERE TenDangNhap = '$user' AND MatKhau = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['HoTen'] = $row['HoTen'];
        $_SESSION['MaQuyen'] = $row['MaQuyen']; 
        header("Location: index.php");
        exit();
    } else {
        $thongbao = "Tài khoản hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống - SPhone Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="trang-dang-nhap">

    <div class="khung-dang-nhap">
        <div class="login-box">
            <div class="login-logo">
                <a href="index.php"><img src="image/logo_xoanen.png" alt="SPhone Logo"></a>
            </div>

            <h2>Đăng nhập hệ thống</h2>
            <?php if($thongbao != "") { echo "<p style='color:red; font-size:13px;'>$thongbao</p>"; } ?>

            <form method="POST" action="login.php" class="login-form">
                <div class="input-group">
                    <label><i class="fa-solid fa-user"></i> Tên đăng nhập</label>
                    <input type="text" name="tendangnhap" required placeholder="Nhập tên đăng nhập vào đây">
                </div>
                <div class="input-group">
                    <label><i class="fa-solid fa-lock"></i> Mật khẩu</label>
                    <input type="password" name="matkhau" required placeholder="Nhập mật khẩu vào đây">
                </div>
                <button type="submit" name="btnDangNhap" class="btn-login-submit">ĐĂNG NHẬP</button>
            </form>

            <div class="login-divider"><span>HOẶC</span></div>

            <script src="https://accounts.google.com/gsi/client" async defer></script>
            <div id="g_id_onload"
                 data-client_id="637132844640-lb88jh65u1keb5icmihndph8au54vid2.apps.googleusercontent.com"
                 data-callback="xuLyGoogleLogin"
                 data-auto_prompt="false">
            </div>
            <div class="g_id_signin" data-type="standard" data-shape="rectangular" data-width="340"></div>

            <div class="login-footer">
                <a href="index.php" class="back-to-home">← Quay về trang chủ</a>
                <a href="register.php">Đăng ký mới</a>
            </div>
        </div>
    </div>

    <script>
    function xuLyGoogleLogin(response) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'login.php';
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'credential';
        input.value = response.credential;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
    </script>
</body>
</html>
<style>
    /* ========================================================
   TRANG ĐĂNG NHẬP (LOGIN.PHP)
   ======================================================== */
.trang-dang-nhap {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}

.khung-dang-nhap {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

.login-box {
    background: #ffffff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    text-align: center;
}

.login-logo img {
    width: 180px;
    margin-bottom: 20px;
}

.login-box h2 {
    color: var(--color-primary);
    margin-bottom: 8px;
    font-size: 24px;
}

.login-subtitle {
    color: #666;
    font-size: 14px;
    margin-bottom: 30px;
}

/* Form đăng nhập */
.login-form {
    text-align: left;
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
    font-size: 14px;
}

.input-group label i {
    color: #1e293b;
    margin-right: 5px;
}

.input-group input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
}

.input-group input:focus {
    border-color: #1e293b;
    box-shadow: 0 0 8px rgba(30, 58, 138, 0.1);
    outline: none;
}

.btn-login-submit {
    width: 100%;
    padding: 14px;
    background-color: #1e293b
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-login-submit:hover {
    background-color: #152c6b;
    transform: translateY(-2px);
}

/* Divider */
.login-divider {
    margin: 25px 0;
    position: relative;
    border-top: 1px solid #eee;
}

.login-divider span {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: #fff;
    padding: 0 15px;
    color: #999;
    font-size: 12px;
}

/* Nút Google */
.btn-google-login {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fff;
    color: #555;
    font-weight: 500;
    transition: 0.2s;
}

.btn-google-login:hover {
    background: #f8f9fa;
    border-color: #ccc;
}

.btn-google-login img {
    width: 18px;
}

/* Footer */
.login-footer {
    margin-top: 25px;
    display: flex;
    justify-content: space-between;
    font-size: 13px;
}

.back-to-home {
    color: #2f80ed;
    font-weight: 500;
}

.login-footer a:hover {
    text-decoration: underline;
}
</style>