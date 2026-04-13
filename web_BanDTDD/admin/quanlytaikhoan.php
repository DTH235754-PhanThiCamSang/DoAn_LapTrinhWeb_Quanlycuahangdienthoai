<?php
session_start();
include '../includes/ketnoi.php';
$p = "../";
// Kiểm tra quyền Admin (MaQuyen = 1) 
if (!isset($_SESSION['MaQuyen']) || $_SESSION['MaQuyen'] != 1) {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location.href='index.php';</script>";
    exit;
}

// Xử lý Xóa tài khoản 
if (isset($_GET['xoa_id'])) {
    $idXoa = $_GET['xoa_id'];
    // Xóa trong CSDL
    $sql_xoa = "DELETE FROM TaiKhoan WHERE MaTaiKhoan = $idXoa";
    if ($conn->query($sql_xoa)) {
        echo "<script>alert('Xóa thành công!'); window.location.href='quanlytaikhoan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Tài Khoản</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f6f9; }
        .khung-admin { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #2f80ed; color: white; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; }
        .btn-them { background: #0bb135; margin-bottom: 15px; }
        .btn-sua { background: #ffc107; color: #000; }
        .btn-xoa { background: #dc3545; }
    </style>
</head>
<body>
    <div class="khung-admin">
        
        <div style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
            <h2 style="color: #c8102e; margin-top: 0; text-transform: uppercase;"><i class="fa-solid fa-gear"></i> QUẢN LÝ TÀI KHOẢN</h2>
            <div style="font-size: 15px;">
                Xin chào Admin: <strong><?php echo isset($_SESSION['HoTen']) ? $_SESSION['HoTen'] : 'Quản trị viên'; ?></strong> | 
                <a href="<?php echo $p; ?>index.php" style="color: #0056b3; text-decoration: underline; font-weight: 500;">Quay lại Cửa hàng</a>
            </div>
        </div>

<a href="themtaikhoan.php" class="btn btn-them">+ Thêm Tài Khoản Mới</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Đăng Nhập</th>
                    <th>Họ Tên</th>
                    <th>Email</th>
                    <th>Số Điện Thoại</th>
                    <th>Quyền</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM TaiKhoan ORDER BY MaTaiKhoan ASC";
                $kq = $conn->query($sql);
                
                if ($kq->num_rows > 0) {
                    while($row = $kq->fetch_assoc()) {
                        $quyen = ($row['MaQuyen'] == 1) ? "<strong style='color:red;'>Admin</strong>" : "Khách hàng";
                        
                        echo "<tr>";
                        echo "<td>" . $row['MaTaiKhoan'] . "</td>";
                        echo "<td>" . $row['TenDangNhap'] . "</td>";
                        echo "<td>" . $row['HoTen'] . "</td>";
                        echo "<td>" . $row['Email'] . "</td>";
                        echo "<td>" . $row['SoDienThoai'] . "</td>";
                        echo "<td>" . $quyen . "</td>";
                        
                        echo "<td>
                                <a href='suataikhoan.php?id=" . $row['MaTaiKhoan'] . "' class='btn btn-sua'>Sửa</a>
                                <a href='quanlytaikhoan.php?xoa_id=" . $row['MaTaiKhoan'] . "' class='btn btn-xoa' onclick='return confirm(\"Bạn có chắc chắn muốn xóa tài khoản này?\");'>Xóa</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Chưa có tài khoản nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>