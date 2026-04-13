<?php
session_start();
include '../includes/ketnoi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    //Nếu không có ai chọn sản phẩm thì về giỏ hàng
    $mangSanPhamChon = isset($_POST['sanpham_chon']) ? $_POST['sanpham_chon'] : [];
    $mangSoLuongMoi = isset($_POST['soluong_chon']) ? $_POST['soluong_chon'] : [];

    if (empty($mangSanPhamChon) || !isset($_SESSION['giohang'])) {
        echo "<script>alert('Lỗi: Không tìm thấy sản phẩm cần thanh toán!'); window.location.href = 'giohang.php';</script>";
        exit();
    }

    // Lấy thông tin khách hàng
    $ten = $_POST['hoten'];
    $sdt = $_POST['sodienthoai'];
    $diachi = $_POST['diachi'];
    $phuongthuc = $_POST['phuongthuc'];

    // Xử lý gộp tên và tính TỔNG TIỀN GỘP
    $tenSPGop = "";
    $tongTienGop = 0;
    $maPB_DaiDien = $mangSanPhamChon[0];

    foreach ($mangSanPhamChon as $maPB) {
        // sản phẩm này còn trong session mới xử lý
        if(isset($_SESSION['giohang'][$maPB])) {
            $item = $_SESSION['giohang'][$maPB];
            
            $soluongThucTe = isset($mangSoLuongMoi[$maPB]) ? (int)$mangSoLuongMoi[$maPB] : 1;
            
            // Gộp tên
            $tenSPGop .= $item['TenSanPham'] . ' (Màu ' . $item['MauSac'] . ' - ' . $item['DungLuong'] . ') x' . $item['SoLuong'] . ' | ';
            
            // Tính số tiền vào hóa đơn
            $tongTienGop += $item['Gia'] * $soluongThucTe;
            
            // Trừ kho
            $conn->query("UPDATE phienban SET SoLuongTon = SoLuongTon - $soluongThucTe WHERE MaPhienBan = $maPB");
            
            // Đặt xong  xóa khỏi giỏ
            unset($_SESSION['giohang'][$maPB]);
        }
    }

    // Nếu làm tổng tiền = 0 thì chặn lại ngay
    if ($tongTienGop == 0) {
        echo "<script>alert('Đơn hàng không hợp lệ!'); window.location.href = 'giohang.php';</script>";
        exit();
    }

    // Lưu đơn hàng vào Database
    $sql = "INSERT INTO DonHang (TenKhachHang, SoDienThoai, DiaChi, TenSanPham, MaPhienBan, SoLuong, TongTien, PhuongThuc) 
            VALUES ('$ten', '$sdt', '$diachi', '$tenSPGop', $maPB_DaiDien, 1, $tongTienGop, '$phuongthuc')";

    if ($conn->query($sql) === TRUE) {
        $maDonHang = $conn->insert_id;
        
        // Cấu hình Mã VietQR
        $STK = "68838683883";        
        $TEN = "PHAN THỊ CAM SANG";       
        $BANK = "TPBANK";                
        $NOI_DUNG = "SPhone Store " . $maDonHang;
        
        // Truyền  biến $tongTienGop vào link QR để khách quét ra đúng số tiền
        $qr_url = "https://img.vietqr.io/image/$BANK-$STK-compact2.jpg?amount=$tongTienGop&addInfo=" . urlencode($NOI_DUNG) . "&accountName=" . urlencode($TEN);
?>
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Thanh toán đơn hàng</title>
        </head>
        <body style="background: #f4f4f4; font-family: Arial, sans-serif; padding-top: 40px;">
            <div style="background: #fff; padding: 30px; border-radius: 10px; max-width: 450px; margin: auto; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                
                <h2 style="color: #2f80ed;">ĐẶT HÀNG THÀNH CÔNG!</h2>
                <p>Mã đơn hàng của bạn: <strong>#<?php echo $maDonHang; ?></strong></p>
                
                <?php if ($phuongthuc == 'Chuyển khoản') { ?>
                    <p style="color: #555;">Vui lòng quét mã dưới đây để thanh toán:</p>
                    
                    <img src="<?php echo $qr_url; ?>" style="width: 100%; max-width: 300px; border-radius: 10px; margin: 15px 0; border: 1px solid #ddd;">
                    
                    <p style="font-size: 18px; margin: 10px 0;">Số tiền: <strong style="color: red; font-size: 24px;"><?php echo number_format($tongTienGop, 0, ',', '.'); ?>đ</strong></p>
                    <p>Nội dung CK: <strong><?php echo $NOI_DUNG; ?></strong></p>
                <?php } else { ?>
                    <p style="color: #28a745; margin: 20px 0; font-size: 50px;">✔</p>
                    <p>Bạn đã chọn thanh toán tại cửa hàng.</p>
                    <p style="font-size: 18px; margin: 10px 0;">Tổng cần thanh toán: <strong style="color: red; font-size: 24px;"><?php echo number_format($tongTienGop, 0, ',', '.'); ?>đ</strong></p>
                <?php } ?>
                
                <div style="margin-top: 30px;">
                    <a href="../index.php" style="padding: 12px 25px; background: #ff8a00; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">Quay về trang chủ</a>
                </div>
            </div>
        </body>
        </html>
<?php
        exit(); 
    } else {
        echo "<script>alert('Lỗi hệ thống: " . $conn->error . "'); window.history.back();</script>";
    }
} else {
    
    header("Location: ../index.php");
    exit();
}
?>