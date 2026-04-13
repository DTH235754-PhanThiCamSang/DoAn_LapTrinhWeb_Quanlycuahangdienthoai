<?php
include '../includes/ketnoi.php';

if(isset($_GET['q'])) {
    $tukhoa = $conn->real_escape_string($_GET['q']);
    
    
    $sql = "SELECT s.MaSanPham, s.TenSanPham, s.HinhAnh, s.GiaKhuyenMai, MIN(p.GiaKhuyenMai) AS GiaMin
            FROM SanPham s
            LEFT JOIN phienban p ON s.MaSanPham = p.MaSanPham
            WHERE s.TenSanPham LIKE '%$tukhoa%' AND s.TrangThai = 1
            GROUP BY s.MaSanPham, s.TenSanPham, s.HinhAnh, s.GiaKhuyenMai
            LIMIT 5";
            
    $kq = $conn->query($sql);

    if($kq && $kq->num_rows > 0) {
        while($row = $kq->fetch_assoc()) {
            $maSP = $row['MaSanPham'];
            $ten = $row['TenSanPham'];
            $hinh = $row['HinhAnh'];
            
            // Lấy giá chuẩn
            $giaThucTe = ($row['GiaMin'] > 0) ? $row['GiaMin'] : $row['GiaKhuyenMai'];
            $gia = number_format($giaThucTe, 0, ',', '.') . '₫';
            
            echo "
            <a href='chitietsanpham.php?id=$maSP' style='display: flex; align-items: center; padding: 10px 15px; border-bottom: 1px solid #f1f1f1; text-decoration: none; color: #333; transition: 0.2s;' onmouseover=\"this.style.background='#f9f9f9'\" onmouseout=\"this.style.background='#fff'\">
                <img src='$hinh' style='width: 45px; height: 45px; object-fit: contain; margin-right: 15px; border-radius: 4px; border: 1px solid #eee;'>
                <div>
                    <h4 style='margin: 0 0 5px 0; font-size: 14px; font-weight: 600;'>$ten</h4>
                    <strong style='color: #d0021c; font-size: 13px;'>$gia</strong>
                </div>
            </a>";
        }
        echo "<div style='text-align: center; padding: 10px; background: #f8f9fa;'>
                <a href='../index.php?timkiem=$tukhoa' style='color: #2f80ed; text-decoration: none; font-size: 13px; font-weight: bold;'>Xem tất cả kết quả &raquo;</a>
              </div>";
    } else {
        echo "<div style='padding: 15px; text-align: center; color: #888; font-size: 14px;'>
                <i class='fa-solid fa-face-frown' style='font-size: 20px; margin-bottom: 5px;'></i><br>
                Không tìm thấy sản phẩm!
              </div>";
    }
}
?>