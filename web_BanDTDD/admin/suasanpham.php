<?php
session_start();
include '../includes/ketnoi.php';

// LẤY THÔNG TIN SẢN PHẨM CẦN SỬA
if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Ép kiểu số nguyên 
    
    $sql_sp = "SELECT * FROM sanpham WHERE MaSanPham = $id";
    $kq_sp = $conn->query($sql_sp);
    if($kq_sp->num_rows == 0) {
        die("Không tìm thấy sản phẩm!");
    }
    $sp = $kq_sp->fetch_assoc();

    $sql_pb = "SELECT * FROM phienban WHERE MaSanPham = $id";
    $kq_pb = $conn->query($sql_pb);
}

// XỬ LÝ KHI BẤM NÚT CẬP NHẬT
if (isset($_POST['btnCapNhat'])) {
    $tenSP = mysqli_real_escape_string($conn, $_POST['TenSanPham']);
    
   
    // Xử lý ảnh chính
    if ($_FILES['HinhAnhMoi']['name'] != '') {
        $tenFile = time() . "_" . basename($_FILES['HinhAnhMoi']['name']);
        
        // Đường dẫn để server cất file ảnh 
        $duongDanLuuFile = "../image/" . $tenFile;
        
        // Chuỗi chữ để lưu vào Database
        $duongDanDB = "image/" . $tenFile;
        
        // Thực hiện lưu file
        move_uploaded_file($_FILES['HinhAnhMoi']['tmp_name'], $duongDanLuuFile);
        
        // Cập nhật CSDL bằng $duongDanDB
        $sql_update_sp = "UPDATE sanpham SET TenSanPham = '$tenSP', HinhAnh = '$duongDanDB' WHERE MaSanPham = $id";
    } else {
        $sql_update_sp = "UPDATE sanpham SET TenSanPham = '$tenSP' WHERE MaSanPham = $id";
    }
    $conn->query($sql_update_sp);

    // CẬP NHẬT PHIÊN BẢN CŨ ---
    if (isset($_POST['phienban'])) {
        foreach ($_POST['phienban'] as $maPB => $duLieu) {
            $giaGoc = (double)$duLieu['GiaGoc'];
            $giaKM = (double)$duLieu['GiaKhuyenMai'];
            $slTon = (int)$duLieu['SoLuongTon'];
            $mauSac = mysqli_real_escape_string($conn, $duLieu['MauSac']); 
            $hinhAnhMau = mysqli_real_escape_string($conn, $duLieu['HinhAnhMau']); 
            
            $sql_update_pb = "UPDATE phienban 
                              SET GiaGoc = $giaGoc, GiaKhuyenMai = $giaKM, SoLuongTon = $slTon, 
                                  MauSac = '$mauSac', HinhAnhMau = '$hinhAnhMau' 
                              WHERE MaPhienBan = $maPB";
            $conn->query($sql_update_pb);
        }
    }

    // THÊM PHIÊN BẢN MỚI ---
    if (isset($_POST['ThemDungLuong']) && trim($_POST['ThemDungLuong']) !== '') {
        $dungLuongMoi = mysqli_real_escape_string($conn, $_POST['ThemDungLuong']);
        $mauSacMoi = mysqli_real_escape_string($conn, $_POST['ThemMauSac']);
        $hinhAnhMoi = mysqli_real_escape_string($conn, $_POST['ThemHinhAnhMau']);
        $giaGocMoi = (double)$_POST['ThemGiaGoc'];
        $giaKMMoi = (double)$_POST['ThemGiaKM'];
        $slTonMoi = (int)$_POST['ThemSLTon'];

        $sql_insert_pb = "INSERT INTO phienban (MaSanPham, DungLuong, MauSac, HinhAnhMau, GiaGoc, GiaKhuyenMai, SoLuongTon) 
                          VALUES ($id, '$dungLuongMoi', '$mauSacMoi', '$hinhAnhMoi', $giaGocMoi, $giaKMMoi, $slTonMoi)";
        $conn->query($sql_insert_pb);
    }

    echo "<script>alert('Cập nhật thành công!'); window.location.href='suasanpham.php?id=$id';</script>";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; padding: 30px; }
        .khung-admin { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); max-width: 800px; margin: auto; }
        .tieu-de-admin { color: #CB1C22; font-weight: bold; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .table-phienban th { background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="khung-admin">
    <h3 class="tieu-de-admin"><i class="fas fa-edit"></i> SỬA THÔNG TIN SẢN PHẨM</h3>
    <a href="quanlysanpham.php" class="text-decoration-none mb-3 d-block">← Quay lại danh sách</a>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label class="form-label text-muted">Tên điện thoại:</label>
            <input type="text" class="form-control" name="TenSanPham" value="<?php echo $sp['TenSanPham']; ?>" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label text-muted">Hình ảnh hiện tại:</label><br>
                <img src="../<?php echo $sp['HinhAnh']; ?>" width="100" class="border p-1 rounded">
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Chọn ảnh mới (Để trống nếu không đổi):</label>
                <input type="file" class="form-control" name="HinhAnhMoi" accept="image/*">
            </div>
        </div>

        <h5 class="mt-4 mb-3" style="color: #333;"><i class="fas fa-boxes"></i> Quản lý các phiên bản (Giá & Kho)</h5>
        <div class="table-responsive">
            <div class="table-responsive">
            <table class="table table-bordered table-phienban align-middle" style="font-size: 14px;">
                <thead class="text-center">
                    <tr>
                        <th width="12%">Dung lượng</th>
                        <th width="15%">Màu sắc</th>
                        <th width="20%">Tên file ảnh màu</th>
                        <th width="18%">Giá gốc (VNĐ)</th>
                        <th width="18%">Giá bán (VNĐ)</th>
                        <th width="10%">Kho</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($kq_pb->num_rows > 0) { 
                        while($pb = $kq_pb->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td class="fw-bold text-center"><?php echo $pb['DungLuong']; ?></td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="phienban[<?php echo $pb['MaPhienBan']; ?>][MauSac]" value="<?php echo $pb['MauSac']; ?>" placeholder="VD: Titan Xanh">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="phienban[<?php echo $pb['MaPhienBan']; ?>][HinhAnhMau]" value="<?php echo $pb['HinhAnhMau']; ?>" placeholder="VD: image/ip-xanh.jpg">
                            </td>
                            <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $pb['MaPhienBan']; ?>][GiaGoc]" value="<?php echo $pb['GiaGoc']; ?>"></td>
                            <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $pb['MaPhienBan']; ?>][GiaKhuyenMai]" value="<?php echo $pb['GiaKhuyenMai']; ?>"></td>
                            <td><input type="number" class="form-control form-control-sm" name="phienban[<?php echo $pb['MaPhienBan']; ?>][SoLuongTon]" value="<?php echo $pb['SoLuongTon']; ?>"></td>
                        </tr>
                    <?php 
                        } 
                    } 
                    ?>
                    
                    <tr style="background-color: #fff9fa;">
                        <td>
                            <input type="text" class="form-control form-control-sm border-danger" name="ThemDungLuong" placeholder="Thêm GB...">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="ThemMauSac" placeholder="Tên màu">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="ThemHinhAnhMau" placeholder="Link ảnh">
                        </td>
                        <td><input type="number" class="form-control form-control-sm" name="ThemGiaGoc" placeholder="Giá Gốc"></td>
                        <td><input type="number" class="form-control form-control-sm" name="ThemGiaKM" placeholder="Giá Bán"></td>
                        <td><input type="number" class="form-control form-control-sm" name="ThemSLTon" placeholder="Kho"></td>
                    </tr>
                </tbody>
            </table>
            <p class="text-muted" style="font-size: 13px;"><em>* Mẹo: Cột "Tên file ảnh màu" bạn chỉ cần gõ đường dẫn ảnh (VD: <b>image/iphone-15-xanh.jpg</b>)</em></p>
        </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" name="btnCapNhat" class="btn btn-danger px-5 py-2 fw-bold" style="background-color: #CB1C22; width: 100%;">
                <i class="fas fa-check"></i> CẬP NHẬT THÔNG TIN
            </button>
        </div>

    </form>
</div>

</body>
</html>