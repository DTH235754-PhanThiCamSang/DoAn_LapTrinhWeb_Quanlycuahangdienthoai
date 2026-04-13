<?php
session_start();
include '../includes/ketnoi.php';

// Kiểm tra xem có nhận được ID của sản phẩm cần xóa không
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Xóa tất cả các phiên bản con (Màu, Dung lượng) của sản phẩm này trước
    $sql_xoa_phienban = "DELETE FROM phienban WHERE MaSanPham = $id";
    $conn->query($sql_xoa_phienban);

    // Xóa sản phẩm chính trong bảng sanpham
    $sql_xoa_sanpham = "DELETE FROM sanpham WHERE MaSanPham = $id";
    
    if ($conn->query($sql_xoa_sanpham) === TRUE) {
        // Xóa thành công, báo alert và chuyển hướng về admin
        echo "<script>
                alert('Đã xóa sản phẩm thành công!');
                window.location.href = 'quanlysanpham.php';
              </script>";
    } else {
        // Báo lỗi nếu CSDL có vấn đề
        echo "<script>
                alert('Lỗi: Không thể xóa sản phẩm này!');
                window.location.href = 'quanlysanpham.php';
              </script>";
    }
} else {
    
    header("Location: quanlysanpham.php");
}

$conn->close();
?>