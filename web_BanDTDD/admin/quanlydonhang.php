<?php

  $p = "../"; //  dòng này để lùi ra ngoài
  include '../includes/header.php'; 
?>

<?php
// BẢO MẬT: Kiểm tra quyền Admin
if (!isset($_SESSION['HoTen']) || $_SESSION['MaQuyen'] != 1) {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location.href='../index.php';</script>";
    exit();
}

// XỬ LÝ CẬP NHẬT TRẠNG THÁI (Nếu Admin bấm Lưu)
if (isset($_POST['btnCapNhat'])) {
    $maDH = $_POST['ma_don_hang'];
    $trangThaiMoi = $_POST['trang_thai_moi'];
    
    $sql_update = "UPDATE DonHang SET TrangThai = '$trangThaiMoi' WHERE MaDonHang = $maDH";
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Đã cập nhật trạng thái đơn hàng #$maDH!'); window.location.href='quanlydonhang.php';</script>";
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $conn->error . "');</script>";
    }
}

// XỬ LÝ THỐNG KÊ (Đếm số lượng đơn theo từng trạng thái)
$thongKe = [
    'Tất cả' => 0, 'Chờ xác nhận' => 0, 'Đang xử lý' => 0, 
    'Đang giao hàng' => 0, 'Hoàn thành' => 0, 'Đã hủy' => 0
];
$sql_tk = "SELECT TrangThai, COUNT(*) as SL FROM DonHang GROUP BY TrangThai";
$rs_tk = $conn->query($sql_tk);
if($rs_tk && $rs_tk->num_rows > 0) {
    while($row = $rs_tk->fetch_assoc()) {
        $thongKe[$row['TrangThai']] = $row['SL'];
        $thongKe['Tất cả'] += $row['SL']; // Cộng dồn tổng số đơn
    }
}

// XỬ LÝ TÌM KIẾM & LẤY DANH SÁCH
$tuKhoa = isset($_GET['tukhoa']) ? trim($_GET['tukhoa']) : '';
$sql_donhang = "SELECT * FROM DonHang ";

if ($tuKhoa !== '') {
    
    $tk_safe = $conn->real_escape_string($tuKhoa);
    // Tìm theo Tên, Số điện thoại hoặc Mã đơn hàng
    $sql_donhang .= " WHERE TenKhachHang LIKE '%$tk_safe%' 
                         OR SoDienThoai LIKE '%$tk_safe%' 
                         OR MaDonHang = '$tk_safe' ";
}

$sql_donhang .= " ORDER BY MaDonHang DESC";
$result_donhang = $conn->query($sql_donhang);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng - Admin SPhone</title>
    <link rel="stylesheet" href="../assets/style.css"> 
<link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

  

    <div class="admin-container">
        <h2 style="color: #333; margin-bottom: 25px;"><i class="fa-solid fa-clipboard-list" style="color: #2f80ed;"></i> TỔNG QUAN ĐƠN HÀNG</h2>
        
        <div class="dashboard-stats">
            <div class="stat-box all">
                <div class="stat-num"><?php echo $thongKe['Tất cả']; ?></div>
                <div class="stat-title">TỔNG ĐƠN</div>
            </div>
            <div class="stat-box pending">
                <div class="stat-num" style="color: #d39e00;"><?php echo $thongKe['Chờ xác nhận']; ?></div>
                <div class="stat-title">CHỜ XÁC NHẬN</div>
            </div>
            <div class="stat-box processing">
                <div class="stat-num" style="color: #117a8b;"><?php echo $thongKe['Đang xử lý']; ?></div>
                <div class="stat-title">ĐANG XỬ LÝ</div>
            </div>
            <div class="stat-box delivering">
                <div class="stat-num" style="color: #0056b3;"><?php echo $thongKe['Đang giao hàng']; ?></div>
                <div class="stat-title">ĐANG GIAO HÀNG</div>
            </div>
            <div class="stat-box completed">
                <div class="stat-num" style="color: #28a745;"><?php echo $thongKe['Hoàn thành']; ?></div>
                <div class="stat-title">HOÀN THÀNH</div>
            </div>
            <div class="stat-box cancelled">
                <div class="stat-num" style="color: #dc3545;"><?php echo $thongKe['Đã hủy']; ?></div>
                <div class="stat-title">ĐÃ HỦY</div>
            </div>
        </div>

        <div class="search-area">
            <form action="quanlydonhang.php" method="GET" class="search-form">
                <input type="text" name="tukhoa" class="search-input" placeholder="Nhập SĐT, Tên khách hoặc Mã ĐH..." value="<?php echo htmlspecialchars($tuKhoa); ?>">
                <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm</button>
                <?php if($tuKhoa !== '') { ?>
                    <a href="quanlydonhang.php" class="reset-btn"><i class="fa-solid fa-rotate-left"></i> Xóa lọc</a>
                <?php } ?>
            </form>
            
            <div class="search-result-count">
                Hiển thị: <strong><?php echo $result_donhang->num_rows; ?></strong> kết quả
            </div>
        </div>
        
        <table class="table-donhang">
            <thead>
                <tr>
                    <th style="width: 8%;">Mã ĐH</th>
                    <th style="width: 17%;">Khách hàng</th>
                    <th style="width: 25%;">Thông tin sản phẩm</th>
                    <th style="width: 12%;">Tổng tiền</th>
                    <th style="width: 12%;">Ngày đặt</th>
                    <th style="width: 13%;">Trạng thái</th>
                    <th style="width: 13%;">Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result_donhang && $result_donhang->num_rows > 0) {
                    while ($dh = $result_donhang->fetch_assoc()) {
                        
                        $mauBadge = "";
                        $trangThai = isset($dh['TrangThai']) ? $dh['TrangThai'] : 'Chờ xác nhận';
                        
                        if ($trangThai == 'Chờ xác nhận') $mauBadge = "bg-cho-xac-nhan";
                        elseif ($trangThai == 'Đang xử lý') $mauBadge = "bg-dang-xu-ly";
                        elseif ($trangThai == 'Đang giao hàng') $mauBadge = "bg-dang-giao";
                        elseif ($trangThai == 'Hoàn thành') $mauBadge = "bg-hoan-thanh";
                        elseif ($trangThai == 'Đã hủy') $mauBadge = "bg-da-huy";
                        else $mauBadge = "bg-cho-xac-nhan";
                        
                        $ngayDat = isset($dh['NgayDatHang']) ? date('d/m/Y H:i', strtotime($dh['NgayDatHang'])) : 'N/A';
                ?>
                <tr>
                    <td class="order-id"><strong>#<?php echo $dh['MaDonHang']; ?></strong></td>
                    <td class="customer-info">
                        <strong class="customer-name"><?php echo $dh['TenKhachHang']; ?></strong><br>
                        <span class="customer-phone"><i class="fa-solid fa-phone"></i> <?php echo $dh['SoDienThoai']; ?></span><br>
                        <span class="customer-address"><i class="fa-solid fa-location-dot"></i> <?php echo $dh['DiaChi']; ?></span>
                    </td>
                    <td>
                        <div class="product-info-box">
                            <?php echo $dh['TenSanPham']; ?>
                        </div>
                    </td>
                    <td class="order-total">
                        <?php echo number_format($dh['TongTien'], 0, ',', '.'); ?>₫
                        <div class="payment-method">
                            <i class="fa-solid fa-money-bill-wave"></i> <?php echo $dh['PhuongThuc']; ?>
                        </div>
                    </td>
                    <td class="order-date">
                        <i class="fa-regular fa-clock"></i> <?php echo $ngayDat; ?>
                    </td>
                    
                    <td><span class="badge <?php echo $mauBadge; ?>"><?php echo $trangThai; ?></span></td>
                    
                    <td>
                        <form action="quanlydonhang.php" method="POST" class="update-form">
                            <input type="hidden" name="ma_don_hang" value="<?php echo $dh['MaDonHang']; ?>">
                            
                            <select name="trang_thai_moi" class="select-status">
                                <option value="Chờ xác nhận" <?php if($trangThai=='Chờ xác nhận') echo 'selected'; ?>>Chờ xác nhận</option>
                                <option value="Đang xử lý" <?php if($trangThai=='Đang xử lý') echo 'selected'; ?>>Đang xử lý</option>
                                <option value="Đang giao hàng" <?php if($trangThai=='Đang giao hàng') echo 'selected'; ?>>Đang giao hàng</option>
                                <option value="Hoàn thành" <?php if($trangThai=='Hoàn thành') echo 'selected'; ?>>Hoàn thành</option>
                                <option value="Đã hủy" <?php if($trangThai=='Đã hủy') echo 'selected'; ?>>Hủy đơn</option>
                            </select>
                            
                            <button type="submit" name="btnCapNhat" class="btn-update">
                                <i class="fa-solid fa-check"></i> Lưu trạng thái
                            </button>
                        </form>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 50px; color: #888; font-size: 16px;'><i class='fa-solid fa-box-open' style='font-size: 40px; color: #ddd; margin-bottom: 10px; display: block;'></i>Không tìm thấy đơn hàng nào!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>