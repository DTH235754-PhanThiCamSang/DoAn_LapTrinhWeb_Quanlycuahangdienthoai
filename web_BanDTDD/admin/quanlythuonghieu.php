<?php
session_start();
include '../includes/ketnoi.php';
$p = "../";



// Xử lý Xóa 
if (isset($_GET['xoa_id'])) {
    $idXoa = (int)$_GET['xoa_id']; 
    $sql_xoa = "DELETE FROM thuonghieu WHERE MaThuongHieu = $idXoa";
    if ($conn->query($sql_xoa)) {
        echo "<script>alert('Xóa thương hiệu thành công!'); window.location.href='quanlythuonghieu.php';</script>";
    }
}

// 1. phân quyền admin
if (!isset($_SESSION['MaQuyen']) || $_SESSION['MaQuyen'] != 1) {
    header("Location: ../index.php"); 
    exit();
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Thương Hiệu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f6f9; }
        .khung-admin { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #2f80ed; color: white; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; font-size: 14px; }
        .btn-them { background: #0bb135; margin-bottom: 15px; }
        .btn-sua { background: #ffc107; color: #000; }
        .btn-xoa { background: #dc3545; }
        .logo-preview { height: 30px; object-fit: contain; }
    </style>
</head>
<body>
    <div class="khung-admin">
        <div style="border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
            <h2 style="color: #c8102e; margin-top: 0; text-transform: uppercase;"><i class="fa-solid fa-tags"></i> QUẢN LÝ THƯƠNG HIỆU</h2>
            <div style="font-size: 15px;">
                Xin chào Admin: <strong><?php echo $_SESSION['HoTen']; ?></strong> | 
                <a href="<?php echo $p; ?>index.php" style="color: #0056b3; text-decoration: underline; font-weight: 500;">Quay về trang chủ</a> 
                
            </div>
        </div>

        <a href="themthuonghieu.php" class="btn btn-them">+ Thêm Thương Hiệu Mới</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Logo</th>
                    <th>Tên Thương Hiệu</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM thuonghieu";
                $kq = $conn->query($sql);
                while($row = $kq->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['MaThuongHieu']}</td>
                            <td><img src='{$p}{$row['HinhLogo']}' class='logo-preview'></td>
                            <td style='font-weight:bold;'>{$row['TenThuongHieu']}</td>
                            <td>
                                <a href='suathuonghieu.php?id={$row['MaThuongHieu']}' class='btn btn-sua'>Sửa</a>
                                <a href='quanlythuonghieu.php?xoa_id={$row['MaThuongHieu']}' class='btn btn-xoa' onclick='return confirm(\"Xóa thương hiệu này?\")'>Xóa</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>