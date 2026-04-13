<?php
session_start();

$p = "../"; 
include '../includes/ketnoi.php';

// PHÂN QUYỀN ADMIN
if (!isset($_SESSION['MaQuyen']) || $_SESSION['MaQuyen'] != 1) {

        header("Location: ../index.php");
        exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm - Admin</title>
    <link rel="stylesheet" href="<?php echo $p; ?>assets/style.css">
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-page">

<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <h2 class="admin-main-title"><i class="fa-solid fa-mobile-screen-button"></i> QUẢN LÝ SẢN PHẨM</h2>
    
    <div class="admin-header-actions">
        <p>Xin chào Admin: <strong><?php echo $_SESSION['HoTen']; ?></strong> | <a href="../index.php" class="link-back-store">Quay lại Cửa hàng</a></p>
        <a href="themsanpham.php" class="btn-add-product"><i class="fa-solid fa-plus"></i> Thêm Sản Phẩm Mới</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 15%;">Hình</th>
                <th style="width: 30%;">Tên Sản Phẩm</th>
                <th style="width: 15%;">Giá Bán</th>
                <th style="width: 10%;">Kho</th>
                <th style="width: 25%;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
                    $sql = "SELECT sp.*, 
                            SUM(pb.SoLuongTon) AS TongTonKho,
                            MIN(pb.GiaKhuyenMai) AS GiaHienThi 
                            FROM sanpham sp 
                            LEFT JOIN phienban pb ON sp.MaSanPham = pb.MaSanPham 
                            GROUP BY sp.MaSanPham 
                            ORDER BY sp.MaSanPham DESC";
                    $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><strong>#<?php echo $row['MaSanPham']; ?></strong></td>
                
                <td><img src="<?php echo $p . $row['HinhAnh']; ?>" class="img-admin-product" alt="Hình SP"></td>
                
                <td><strong style="color: #1E3A8A;"><?php echo $row['TenSanPham']; ?></strong></td>
                <td>
                    <strong style="color: #d0021c;">
                        <?php 
                            if(isset($row['GiaHienThi']) && $row['GiaHienThi'] > 0) {
                                echo number_format($row['GiaHienThi'], 0, ',', '.');
                            } else {
                                echo "Chưa có giá"; 
                            }
                        ?>₫
                    </strong>
                </td>                
                <td><span class="badge-stock"><?php echo isset($row['TongTonKho']) && $row['TongTonKho'] != "" ? $row['TongTonKho'] : "0"; ?></span></td>                <td>
                    <div class="action-buttons">
                        <a href="suasanpham.php?id=<?php echo $row['MaSanPham']; ?>" class="btn-edit-product"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                        <button class="btn-delete-product" onclick="xacNhanXoa(<?php echo $row['MaSanPham']; ?>, '<?php echo $row['TenSanPham']; ?>')"><i class="fa-solid fa-trash"></i> Xóa</button>
                    </div>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='6' class='no-data'><i class='fa-solid fa-box-open'></i> Chưa có sản phẩm nào</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    function xacNhanXoa(id, tenSanPham) {
        let xacNhan = confirm("Bạn có chắc chắn muốn xóa điện thoại '" + tenSanPham + "' không?");
        if (xacNhan) {
            window.location.href = "xoasanpham.php?id=" + id;
        }
    }
</script>

</body>
</html>