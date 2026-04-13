<?php
session_start();
include '../includes/ketnoi.php';

if (isset($_POST['btnThemVaoGio']) || isset($_POST['btnMuaNgay'])) {
    $maPB = $_POST['maphienban'];

    // Nếu ID trống hoặc không tồn tại/hết hàng trong DB
    if (empty($maPB)) {
        echo "<script>alert('Lỗi: Phiên bản này hiện không khả dụng!'); window.history.back();</script>";
        exit();
    }

    // Truy vấn kiểm tra tồn kho thực tế
    $check_sql = "SELECT * FROM phienban WHERE MaPhienBan = $maPB AND SoLuongTon > 0";
    $res = $conn->query($check_sql);

    if ($res->num_rows == 0) {
        // hết hàng hoặc không tồn tại
        echo "<script>alert('Rất tiếc, sản phẩm này vừa hết hàng!'); window.history.back();</script>";
        exit();
    }

    // --- còn hàng thì mới CHẠY CODE THÊM VÀO GIỎ  ---
    $row = $res->fetch_assoc();
    // Lấy thêm thông tin từ bảng sanpham để có tên máy
    $maSP = $row['MaSanPham'];
    $sp_info = $conn->query("SELECT TenSanPham, HinhAnh FROM sanpham WHERE MaSanPham = $maSP")->fetch_assoc();

    $item = [
        'MaPhienBan' => $maPB,
        'TenSanPham' => $sp_info['TenSanPham'],
        'HinhAnh'    => $sp_info['HinhAnh'],
        'DungLuong'  => $row['DungLuong'],
        'MauSac'     => $row['MauSac'],
        'Gia'        => $row['GiaKhuyenMai'],
        'SoLuong'    => 1
    ];

        //  Kiểm tra xem giỏ hàng đã tồn tại chưa
        if (!isset($_SESSION['giohang'])) {
            $_SESSION['giohang'] = [];
        }

        // Nếu sản phẩm (cùng MaPhienBan) đã có trong giỏ thì tăng số lượng
        if (isset($_SESSION['giohang'][$maPB])) {
            $_SESSION['giohang'][$maPB]['SoLuong'] += 1;
        } else {
            // Nếu chưa có thì thêm mới vào
            $_SESSION['giohang'][$maPB] = $item;
        }

        if (isset($_POST['btnMuaNgay'])) {
            // Khách bấm MUA NGAY -> Đẩy thẳng sang trang Giỏ hàng
            $_SESSION['sp_mua_ngay'] = $maPB;
            session_write_close();
            echo "<script>window.location.href='../giohang.php';</script>";
        } else {
            // Khách bấm THÊM VÀO GIỎ -> Báo thành công, ở lại trang cũ
            echo "<script>
                    alert('Đã thêm sản phẩm vào giỏ hàng!'); 
                    window.location.href='../chitietsanpham.php?id=$maSP';
                  </script>";
        }
    }

?>